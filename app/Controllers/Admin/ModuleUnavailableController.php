<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Response;
use App\Domain\Modules\ProductModuleRegistry;

final class ModuleUnavailableController extends AdminController
{
    public function show(string $module): Response
    {
        $user = $this->requireUser();
        if ($user instanceof Response) return $user;
        $name = ProductModuleRegistry::all()[$module]['name'];
        return $this->adminView('admin/error', [
            'title' => 'Módulo deshabilitado',
            'message' => 'El módulo '.$name.' está deshabilitado en Configuración del producto.',
            'user' => $user,
        ], 403);
    }
}
