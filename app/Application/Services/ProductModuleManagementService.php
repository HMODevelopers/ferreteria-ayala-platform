<?php
declare(strict_types=1);

namespace App\Application\Services;

use App\Application\Exceptions\OperationConflict;
use App\Application\Repositories\AccessRepository;
use App\Application\Repositories\AuditRepository;
use App\Core\Persistence\Connection;
use App\Domain\Access\User;
use App\Domain\Modules\ProductModulePolicy;
use App\Domain\Modules\ProductModuleRegistry;
use App\Infrastructure\Persistence\PdoModuleRepository;

final class ProductModuleManagementService
{
    public function __construct(
        private readonly PdoModuleRepository $modules,
        private readonly AccessRepository $access,
        private readonly AuditRepository $audit,
        private readonly Connection $connection,
    ) {}

    public function configuration(): array
    {
        $definitions = ProductModuleRegistry::all();
        $states = $this->modules->productStates();
        $enabled = $this->availability($definitions, $states);
        $names = array_map(static fn(array $module): string => $module['name'], $definitions);
        $configuration = [];
        foreach ($definitions as $code => $definition) {
            $definition['enabled'] = $enabled[$code];
            $definition['blocker'] = ProductModulePolicy::changeBlocker($code, !$enabled[$code], $enabled, $definitions);
            $definition['revision'] = $states[$code]['product_revision'] ?? null;
            $definition['dependencies'] = array_map(static fn(string $code): string => $names[$code], $definition['dependencies']);
            $definition['integrations'] = array_map(static fn(string $code): string => $names[$code], $definition['integrations']);
            $configuration[$code] = $definition;
        }
        uasort($configuration, static fn(array $a, array $b): int => ($a['blocker'] !== null) <=> ($b['blocker'] !== null));
        return $configuration;
    }

    public function change(User $actor, string $code, bool $enabled, int $revision): void
    {
        $this->connection->transaction(function () use ($actor, $code, $enabled, $revision): void {
            $user = $this->access->findUserById($actor->id ?? 0, true);
            if (!$user?->active || $user->sessionVersion !== $actor->sessionVersion
                || !$this->access->isGlobalAdministrator($user->id ?? 0)) {
                throw new OperationConflict('Se requiere una sesión activa de administrador global.');
            }

            $states = $this->modules->productStates(true);
            $availability = $this->availability(ProductModuleRegistry::all(), $states);
            ProductModulePolicy::assertTransition($code, $enabled, $availability);
            $state = $states[$code] ?? [];
            if (!isset($state['product_revision'])) {
                throw new OperationConflict('La instalación requiere registrar este módulo antes de configurarlo.');
            }
            if ((int) $state['product_revision'] !== $revision) {
                throw new OperationConflict('La disponibilidad cambió. Recarga la página antes de continuar.');
            }
            if ($availability[$code] === $enabled) return;
            $this->modules->setProductEnabled((int) $state['id'], $enabled);
            $this->audit->record($user->id, 'product.module.change', 'module', $code, null, 'success',
                context: ['changed_fields' => ['enabled_before' => $availability[$code], 'enabled_after' => $enabled]]);
        });
    }

    private function availability(array $definitions, array $states): array
    {
        $enabled = [];
        foreach ($definitions as $code => $definition) {
            $enabled[$code] = $definition['essential'] || (bool) ($states[$code]['is_product_enabled'] ?? true);
        }
        return $enabled;
    }
}
