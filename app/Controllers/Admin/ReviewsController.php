<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\{AppKernel, Request, Response};

final class ReviewsController extends AdminController
{
    private function wantsJson():bool {return str_contains(strtolower((string)($_SERVER['HTTP_ACCEPT']??'')),'application/json');}
    private function json(array $payload,int $status=200):Response {return new Response(json_encode($payload,JSON_THROW_ON_ERROR),$status,['Content-Type'=>'application/json; charset=UTF-8','Cache-Control'=>'no-store, private']);}
    public function index(Request $request): Response
    {
        $user=$this->requireUser();if($user instanceof Response)return $user;
        if($error=$this->requirePermission($user,'cms.view'))return $error;
        if(!AppKernel::publicReviews()->installed())return $this->adminView('admin/error',['title'=>'Moderación pendiente','message'=>'Aplica la migración de reseñas de clientes para habilitar esta bandeja.','user'=>$user],503);
        $status=$request->query('status','pending');if(!in_array($status,['pending','approved','rejected','all'],true))$status='pending';
        $offset=max(0,(int)$request->query('offset','0'));
        return $this->adminView('admin/reviews/index',['title'=>'Reseñas de clientes','activeNav'=>'reviews','user'=>$user,'status'=>$status,'offset'=>$offset,'rows'=>AppKernel::publicReviews()->listing($status,$offset),'counts'=>AppKernel::publicReviews()->counts(),'canModerate'=>AppKernel::access()->hasPermission($user->id,'cms.publish',null)]);
    }

    public function action(Request $request): Response
    {
        $json=$this->wantsJson();
        $user=$this->requireUser();if($user instanceof Response)return $json?$this->json(['ok'=>false,'message'=>'Tu sesión terminó. Ingresa nuevamente antes de moderar.'],401):$user;
        if($error=$this->requireCsrf($request,$user))return $json?$this->json(['ok'=>false,'message'=>'La solicitud caducó. Actualiza la bandeja e intenta nuevamente.'],419):$error;
        if($error=$this->requirePermission($user,'cms.publish'))return $json?$this->json(['ok'=>false,'message'=>'No tienes permiso para moderar reseñas.'],403):$error;
        try{
            AppKernel::publicReviews()->moderate($request->integer('id'),$request->integer('lock_version'),$request->input('action'),$user->id);
            $message=$request->input('action')==='approve'?'Reseña aprobada y publicada.':'Reseña rechazada; no se mostrará en el sitio.';
            if($json)return $this->json(['ok'=>true,'message'=>$message]);
            AppKernel::session()->flash('success',$message);
        }catch(\InvalidArgumentException|\App\Application\Exceptions\ApplicationException $e){if($json)return $this->json(['ok'=>false,'message'=>$e->getMessage()],422);AppKernel::session()->flash('error',$e->getMessage());}
        catch(\Throwable){$message='No se pudo moderar la reseña. No se confirmaron cambios.';if($json)return $this->json(['ok'=>false,'message'=>$message],500);AppKernel::session()->flash('error',$message);}
        return Response::redirect('/admin/reviews');
    }
}
