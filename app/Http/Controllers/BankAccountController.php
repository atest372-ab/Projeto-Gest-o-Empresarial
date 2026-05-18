<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class BankAccountController extends Controller
{
    public function index()
    {
        return Inertia::render('Financial/Accounts', [
            'accounts' => [] // Passa os dados para a tua tabela se necessário
        ]);
    }
}