<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditTrail
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Apenas grava logs para ações que alteram dados (ou acessos diretos a menus)
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE']) || $request->routeIs('audit.logs')) {
            
            $action = match ($request->method()) {
                'POST'   => 'CREATE',
                'PUT'    => 'UPDATE',
                'PATCH'  => 'UPDATE',
                'DELETE' => 'DELETE',
                default  => 'READ',
            };

            AuditLog::create([
                'user_id'       => Auth::id(),
                'user_name'     => Auth::user() ? Auth::user()->name : 'Anónimo',
                'menu_accessed' => $request->path(),
                'action'        => $action,
                'ip_address'    => $request->ip(),
                'user_agent'    => substr($request->userAgent(), 0, 255),
            ]);
        }

        return $response;
    }
}