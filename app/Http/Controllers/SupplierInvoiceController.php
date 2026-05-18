<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class SupplierInvoiceController extends Controller
{
    public function index()
    {
        return Inertia::render('Financial/InvoicesSuppliers', [
            'invoices' => []
        ]);
    }
}