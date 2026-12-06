<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Contact;
use App\Models\Idea;

class FormController extends Controller
{
    public function submitContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ], [
            'name.required' => 'Veuillez saisir votre nom complet.',
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'subject.required' => 'Veuillez choisir un sujet.',
            'message.required' => 'Veuillez rédiger votre message.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $contact = Contact::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Merci ' . e($contact->name) . ', votre message a bien été envoyé et transmis à notre équipe d\'administration !'
        ]);
    }

    public function submitIdea(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'sector' => 'required|string|max:255',
            'description' => 'required|string',
        ], [
            'name.required' => 'Veuillez saisir votre nom complet.',
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'sector.required' => 'Veuillez choisir un secteur d\'impact.',
            'description.required' => 'Veuillez décrire votre problème ou votre idée d\'innovation.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $idea = Idea::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Merci ' . e($idea->name) . ' ! Votre idée/problème a bien été enregistrée et transmise à notre pôle R&D (Labo).'
        ]);
    }
}
