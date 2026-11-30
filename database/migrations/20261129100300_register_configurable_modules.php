<?php
declare(strict_types=1);

use App\Core\Persistence\Migration;

return new Migration(
    '20261129100300_register_configurable_modules',
    'Register availability for every optional product module',
    static function (PDO $pdo): void {
        $names = [
            'M03' => 'Catálogo', 'M04' => 'Precios e impuestos', 'M05' => 'Inventario',
            'M06' => 'Compras', 'M07' => 'Clientes', 'M08' => 'Cotizaciones',
            'M09' => 'Transferencias', 'M10' => 'Entregas', 'M11' => 'Sitio público y contenidos',
            'M12' => 'Notificaciones y tareas', 'M14' => 'Devoluciones',
        ];
        $statement = $pdo->prepare('INSERT INTO modules (code, name, is_globally_enabled, requires_branch_enablement, publication_enabled)
            VALUES (?, ?, ?, 0, ?) ON DUPLICATE KEY UPDATE code = modules.code');
        foreach ($names as $code => $name) {
            // Preserve the default unpublished site and web intake in a fresh installation.
            $statement->execute([$code, $name, $code === 'M11' ? 0 : 1, in_array($code, ['M08', 'M11'], true) ? 0 : null]);
        }
    },
    // Keep registered module rows and saved availability on reversal.
    static function (PDO $pdo): void {},
    static function (PDO $pdo): void {},
);
