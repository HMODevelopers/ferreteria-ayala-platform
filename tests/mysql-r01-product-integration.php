<?php
declare(strict_types=1);

use App\Application\Exceptions\OperationConflict;
use App\Application\Services\{CmsManagementService, ProductModuleManagementService, PublicQuoteRequestService};
use App\Domain\Modules\ProductModuleRegistry;
use App\Infrastructure\Persistence\{PdoAccessRepository, PdoAuditRepository, PdoCmsRepository, PdoModuleRepository};

if (PHP_SAPI !== 'cli') exit(2);
$cliEnvironment = 'testing';
require dirname(__DIR__).'/bootstrap/cli.php';
require dirname(__DIR__).'/bootstrap/app.php';
require __DIR__.'/m10-support.php';

function r01Browser(array $payload, array $env): void
{
    $process = proc_open(['node', 'tests/r01-product-browser.mjs'],
        [0 => ['pipe', 'r'], 1 => STDOUT, 2 => STDERR], $pipes, dirname(__DIR__), $env);
    if (!is_resource($process)) throw new RuntimeException('Could not start real browser.');
    fwrite($pipes[0], json_encode($payload, JSON_THROW_ON_ERROR));
    fclose($pipes[0]);
    m10check(proc_close($process) === 0, 'Browser phase '.$payload['phase']);
}

function r01Reject(callable $change, string $reason): void
{
    try {
        $change();
    } catch (OperationConflict $error) {
        m10check(str_contains($error->getMessage(), $reason), 'Denied change identifies '.$reason);
        return;
    }
    throw new RuntimeException('Expected rejection: '.$reason);
}

$fixture = new M10Fixture('20261129100300_register_configurable_modules', 87);
$server = null;
$cleanable = false;
$stage = 'isolated migrations';
$exit = 1;
try {
    $fixture->start();
    $cleanable = true;
    $f = $fixture->fixtures();
    $p = $fixture->pdo;
    $env = array_replace(getenv(), ['SESSION_SECURE_COOKIE' => '0']);
    foreach ($fixture->v as $key => $value) $env['DB_'.strtoupper($key)] = $value;
    $stage = 'administrator and operator permissions';
    $operator = ['email' => 'r01-operator@example.test', 'password' => 'R01-aA7-'.bin2hex(random_bytes(18))];
    $access = new PdoAccessRepository($fixture->cn);
    $p->prepare('INSERT INTO users(email,display_name,password_hash,is_active,is_product_provider) VALUES(?,?,?,1,1)')
        ->execute([$operator['email'], 'Operación de integración', App\Domain\Access\PasswordPolicy::hash($operator['password'])]);
    $operatorId = (int) $p->lastInsertId();
    $permissions = $p->query("SELECT id FROM permissions WHERE code IN ('dashboard.view','reports.view','reports.export','cms.configure')")
        ->fetchAll(PDO::FETCH_COLUMN);
    $role = $access->createRole('R01_OPERATOR', 'Operación de integración', null, array_map('intval', $permissions));
    $access->replaceAssignments($operatorId, [['role_id' => $role, 'branch_id' => null]], []);
    $adminUser = $access->findUserById($f['actor']);
    $operatorUser = $access->findUserById($operatorId);
    m10check($access->isGlobalAdministrator($adminUser->id), 'The installation administrator has the standard global role');
    m10check(!$access->isGlobalAdministrator($operatorId), 'The old provider flag does not grant the global role');
    $p->exec("UPDATE modules SET is_globally_enabled=1, publication_enabled=1 WHERE code IN ('M08','M11')");
    $p->exec("UPDATE modules SET requires_branch_enablement=1 WHERE code='M08'");
    $p->prepare('UPDATE branches SET accepts_web_quotes=1 WHERE id=?')->execute([$f['branch']]);
    $p->prepare("INSERT INTO branch_modules(branch_id,module_id,is_enabled) SELECT ?,id,1 FROM modules WHERE code='M08'")->execute([$f['branch']]);
    $cmsRepo = new PdoCmsRepository($fixture->cn);
    $cms = new CmsManagementService($cmsRepo, $fixture->cn);
    $publicRequests = new PublicQuoteRequestService($cmsRepo, $fixture->cn);
    m10check($publicRequests->enabled($f['branch']), 'A previously authorized branch can receive public quotations');
    $pageId = $cms->save('pages', ['slug' => 'r01-integracion', 'title' => 'Página conservada', 'body' => 'Contenido de integración.', 'status' => 'published', 'operation_key' => bin2hex(random_bytes(24))], [], $f['actor']);
    $modules = new PdoModuleRepository($fixture->cn);
    $product = new ProductModuleManagementService($modules, $access, new PdoAuditRepository($fixture->cn), $fixture->cn);

    $stage = 'real HTTP application';
    $listener = stream_socket_server('tcp://127.0.0.1:0');
    if ($listener === false) throw new RuntimeException('Local port unavailable.');
    $address = stream_socket_get_name($listener, false);
    fclose($listener);
    $base = 'http://'.$address;
    $screenshotDir = sys_get_temp_dir().'/ayala-r01-'.bin2hex(random_bytes(6));
    mkdir($screenshotDir, 0700);
    $env['APP_URL'] = $base;
    $env['M11_PRIVATE_DIRECTORY'] = $screenshotDir;
    $serverLog = fopen($screenshotDir.'/php.log', 'w');
    $server = proc_open([PHP_BINARY, '-S', $address, '-t', 'public', 'public/router.php'],
        [0 => ['file', '/dev/null', 'r'], 1 => $serverLog, 2 => $serverLog], $pipes, dirname(__DIR__), $env);
    if (!is_resource($server)) throw new RuntimeException('Could not start PHP HTTP.');
    $ready = false;
    for ($attempt = 0; $attempt < 40 && !$ready; $attempt++) {
        $socket = @stream_socket_client('tcp://'.$address, timeout: 0.25);
        if ($socket !== false) { fclose($socket); $ready = true; }
        else usleep(100000);
    }
    m10check($ready, 'PHP application is serving requests');
    $browser = ['base' => $base, 'admin' => ['email' => $f['email'], 'password' => $f['password']],
        'operator' => $operator, 'branch' => $f['branch'],
        'moduleNames' => array_column(ProductModuleRegistry::all(), 'name'),
        'screenshotDir' => $screenshotDir];
    r01Browser($browser + ['phase' => 'product'], $env);

    $stage = 'persisted states and dependencies';
    m10check((int) $modules->stateByCode('M13')['product_revision'] === 2, 'MariaDB persisted both browser transitions');
    m10check($modules->isProductEnabled('M13'), 'Reportes is enabled after the browser reactivation');
    m10check(!$publicRequests->enabled($f['branch']), 'Closing web intake blocks an otherwise authorized branch');
    $intake = $modules->stateByCode('M08');
    m10check((int) $intake['publication_enabled'] === 0 && (int) $intake['is_globally_enabled'] === 1
        && (int) $intake['is_product_enabled'] === 1, 'Closing public intake leaves the commercial and product settings enabled');
    m10check((int) $p->query("SELECT COUNT(*) FROM pages WHERE id=$pageId")->fetchColumn() === 1, 'Publication and reports preserve CMS data');
    $events = $p->query("SELECT actor_user_id, context_json FROM audit_logs WHERE action='product.module.change' AND resource_id='M13' AND outcome='success' ORDER BY id")->fetchAll();
    m10check(count($events) === 2, 'Two transitions are audited');
    foreach ($events as $index => $event) {
        $fields = json_decode($event['context_json'], true, flags: JSON_THROW_ON_ERROR)['changed_fields'];
        m10check((int) $event['actor_user_id'] === $adminUser->id && $fields === ['enabled_before' => $index === 0, 'enabled_after' => $index === 1], 'Audit records the superadmin and both states');
    }
    $product->change($adminUser, 'M13', false, 2);
    r01Reject(fn() => $product->change($adminUser, 'M13', true, 2), 'Recarga la página');
    $product->change($adminUser, 'M13', true, 3);
    r01Reject(fn() => $product->change($adminUser, 'M05', false, 0), 'Compras');

    $stage = 'isolated blocked CMS state';
    $cms->configure('intake_global', null, true, false, $f['actor']);
    $p->exec("UPDATE modules SET is_product_enabled=0 WHERE code='M08'");
    m10check(!$publicRequests->enabled($f['branch']), 'Product configuration blocks intake even with publication and the branch enabled');
    $p->exec("UPDATE modules SET is_product_enabled=1 WHERE code='M08'");
    $cms->configure('intake_global', null, false, true, $f['actor']);
    $p->exec("UPDATE modules SET is_product_enabled=0 WHERE code='M08'");
    r01Browser($browser + ['phase' => 'cms-blocked'], $env);
    m10check(!$modules->isProductEnabled('M08') && (int) $modules->stateByCode('M08')['publication_enabled'] === 0, 'CMS cannot alter the product state or reactivate publication');
    $p->exec("UPDATE modules SET is_product_enabled=1 WHERE code='M08'");
    r01Browser($browser + ['phase' => 'modules'], $env);
    m10check((int) $p->query("SELECT COUNT(*) FROM modules WHERE is_product_enabled=1")->fetchColumn() === 12, 'Every optional module can be restored');

    $stage = 'authorization and isolated cleanup';
    r01Reject(fn() => $product->change($operatorUser, 'M13', false, 4), 'sesión activa de administrador global');
    $access->setUserActive($adminUser->id, false);
    r01Reject(fn() => $product->change($adminUser, 'M13', false, 4), 'sesión activa de administrador global');
    proc_terminate($server);
    proc_close($server);
    $server = null;
    $cleanable = false;
    $fixture->cleanup();
    printf("PASS: %d comprobaciones PHP/MariaDB. Capturas en %s.\n", count($GLOBALS['m10_verified_checks']), $screenshotDir);
    $exit = 0;
} catch (Throwable $error) {
    fwrite(STDERR, 'ERROR R01 ['.$stage.'] '.($error instanceof PDOException ? 'SQLSTATE '.$error->getCode() : $error->getMessage()).' en línea '.$error->getLine()."\n");
    if (isset($screenshotDir)) fwrite(STDERR, 'Capturas y registro privado del servidor en '.$screenshotDir."\n");
} finally {
    if (is_resource($server)) { proc_terminate($server); proc_close($server); }
    if ($cleanable) {
        try { $fixture->cleanup(); }
        catch (Throwable) { fwrite(STDERR, "La limpieza del esquema aislado quedó pendiente.\n"); }
    }
    $fixture->unlock();
}
exit($exit);
