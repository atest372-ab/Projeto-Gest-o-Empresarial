<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompanyController extends Controller
{
    public function edit()
    {
        // Pega no primeiro registo ou cria um vazio
        $settings = CompanySetting::first() ?? new CompanySetting();
        return Inertia::render('settings/Company', ['settings' => $settings]);
    }

    public function update(Request $request)
    {
        $settings = CompanySetting::first() ?? new CompanySetting();

        $validated = $request->validate([
            'name' => 'required|string',
            'nif' => 'required|string',
            'address' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'city' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        $settings->fill($validated);
        $settings->save();

        return back()->with('success', 'Dados da empresa atualizados!');
    }
}