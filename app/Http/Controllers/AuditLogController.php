<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Inertia\Inertia;
use Inertia\Response;

class AuditLogController extends Controller
{
    public function index(): Response
    {
        // Vai buscar os logs mais recentes paginados
        $logs = AuditLog::orderBy('created_at', 'desc')->paginate(15);

        return Inertia::render('Audit/Logs', [
            'logs' => $logs
        ]);
    }
}