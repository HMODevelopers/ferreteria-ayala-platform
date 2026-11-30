<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\{AppKernel, Request, Response};
use App\Domain\Access\User;

final class ProductConfigurationController extends AdminController
{
    private const PATH = '/admin/product-configuration';

    public function index(Request $request): Response
    {
        $administrator = $this->requireGlobalAdministrator();
        if ($administrator instanceof Response) return $administrator;
        return $this->adminView('admin/product/configuration', [
            'title' => 'Configuración del producto',
            'activeNav' => 'product_configuration',
            'user' => $administrator,
            'modules' => AppKernel::productModuleManagement()->configuration(),
        ]);
    }

    public function update(Request $request): Response
    {
        $administrator = $this->requireGlobalAdministrator();
        if ($administrator instanceof Response) return $administrator;
        if ($denied = $this->requireCsrf($request, $administrator)) return $denied;

        $code = $request->input('code');
        $enabled = $request->input('enabled');
        $revision = filter_var($request->input('revision'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        return $this->run(function () use ($administrator, $code, $enabled, $revision): void {
            if (!in_array($enabled, ['0', '1'], true) || $revision === false) {
                throw new \InvalidArgumentException('El cambio de disponibilidad no es válido.');
            }
            AppKernel::productModuleManagement()->change($administrator, $code, $enabled === '1', $revision);
        }, 'Disponibilidad guardada.', self::PATH, $administrator->id, 'product.module.change', 'module');
    }

    private function requireGlobalAdministrator(): User|Response
    {
        $user = $this->requireUser();
        if ($user instanceof Response || AppKernel::access()->isGlobalAdministrator($user->id ?? 0)) return $user;
        try {
            AppKernel::audit()->record($user->id, 'authorization.denied', 'product_configuration', null, null, 'denied',
                context: ['reason' => 'global_admin_required']);
        } catch (\Throwable) {}
        return $this->adminView('admin/error', [
            'title' => 'Acceso denegado',
            'message' => 'La configuración del producto está reservada a los administradores globales.',
            'user' => $user,
        ], 403);
    }
}
