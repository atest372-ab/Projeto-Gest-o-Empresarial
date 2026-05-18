<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'entity_id' => 'required|exists:entities,id',
            'name'      => 'required|string|max:255',
            'role'      => 'nullable|string|max:255',
            'email'     => 'nullable|email|max:255',
            'phone'     => 'nullable|string|max:20',
        ]);

        Contact::create($validated);

        return Redirect::back()->with('success', 'Contacto adicionado com sucesso!');
    }

    // NOVA FUNÇÃO: ELIMINAR
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return Redirect::back()->with('success', 'Contacto removido.');
    }
}