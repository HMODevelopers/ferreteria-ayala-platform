<?php
declare(strict_types=1);

namespace App\Domain\Modules;

use App\Application\Exceptions\OperationConflict;

/** Validates a proposed product configuration without changing other modules. */
final class ProductModulePolicy
{
    public static function changeBlocker(string $code, bool $enable, array $enabled, array $modules): ?string
    {
        if (!isset($modules[$code])) throw new \InvalidArgumentException('El módulo no está registrado.');
        $module = $modules[$code];
        if (!$enable && $module['essential']) {
            return 'Este módulo es esencial. '.$module['essentialReason'];
        }

        $blocking = [];
        if ($enable) {
            foreach ($module['dependencies'] as $dependency) {
                if (!($enabled[$dependency] ?? false)) $blocking[] = $modules[$dependency]['name'];
            }
            return $blocking ? 'Primero habilita: '.implode(', ', $blocking).'.' : null;
        }

        foreach ($modules as $dependentCode => $dependent) {
            if (($enabled[$dependentCode] ?? false) && in_array($code, $dependent['dependencies'], true)) {
                $blocking[] = $dependent['name'];
            }
        }
        return $blocking ? 'Primero deshabilita los módulos que lo requieren: '.implode(', ', $blocking).'.' : null;
    }

    public static function assertTransition(string $code, bool $enable, array $enabled): void
    {
        $blocker = self::changeBlocker($code, $enable, $enabled, ProductModuleRegistry::all());
        if ($blocker !== null) throw new OperationConflict($blocker);
    }
}
