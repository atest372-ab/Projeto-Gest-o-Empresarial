<?php

namespace App\Http\Controllers;

use App\Models\Entity;
use App\Models\Contact;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'stats' => [
                'total_clients' => \App\Models\Entity::whereIn('type', ['cliente', 'ambos'])->count(),
                'total_products' => \App\Models\Product::count(),
                'total_proposals' => \App\Models\Proposal::count(),
                'proposals_value' => \App\Models\Proposal::sum('total_amount'),
            ],
            'recent_proposals' => \App\Models\Proposal::with('entity')
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}