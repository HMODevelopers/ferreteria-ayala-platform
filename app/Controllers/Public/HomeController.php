<?php
declare(strict_types=1);
namespace App\Controllers\Public;
use App\Core\{AppKernel, Controller, Request, Response};
use App\Data\DemoHomeData;
final class HomeController extends Controller {
    public function index(Request $request): Response
    {
        try {
            if (!AppKernel::productEnabled('M11')) {
                return new Response('El sitio público está deshabilitado.', 404, ['Cache-Control' => 'no-store']);
            }
        } catch (\App\Core\Persistence\PersistenceException|\PDOException) {
            // Installations without a database may still show the published demo.
        }
        return CmsController::enabled() ? (new CmsController())->home($request) : $this->view('public/home', DemoHomeData::all());
    }
}
