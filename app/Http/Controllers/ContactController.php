<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactRequest;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'service' => 'required',
            'message' => 'required',
        ]);

        // Envoi du mail à TA propre adresse
        Mail::to('ton-email@exemple.com')->send(new ContactRequest($data));

        return back()->with('success', 'Votre demande a été envoyée ! MetaTech vous recontacte très bientôt.');
    }
}