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
            
            switch ($request->method()) {
                case 'POST':
                    $action = 'CREATE';
                    break;
                case 'PUT':
                case 'PATCH':
                    $action = 'UPDATE';
                    break;
                case 'DELETE':
                    $action = 'DELETE';
                    break;
                default:
                    $action = 'READ';
                    break;
            }

            // 🚀 Segurança Avançada: Evita quebra se o utilizador fizer logout ou for um visitante anónimo
            $user = Auth::user();

            AuditLog::create([
                'user_id'       => $user ? $user->id : null,
                'user_name'     => $user ? $user->name : 'Anónimo',
                'menu_accessed' => $request->path(),
                'action'        => $action,
                'ip_address'    => $request->ip(),
                'user_agent'    => $request->userAgent() ? substr($request->userAgent(), 0, 255) : null,
            ]);
        }

        return $response;
    }
}