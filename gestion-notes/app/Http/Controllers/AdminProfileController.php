<?php

namespace App\Http\Controllers;

use App\Models\AdminProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProfileController extends Controller
{
    /**
     * Page profil admin
     */
    public function edit()
    {
        $admin = AdminProfile::getInstance();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Mettre à jour nom/email
     */
    public function update(Request $request)
    {
        $request->validate([
            'nom'   => 'required|string|max:100',
            'email' => 'required|email|max:150',
        ]);

        $admin = AdminProfile::getInstance();
        $admin->update($request->only('nom', 'email'));

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    /**
     * Upload de la photo de profil
     */
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'photo.required' => 'Veuillez sélectionner une photo.',
            'photo.image'    => 'Le fichier doit être une image.',
            'photo.mimes'    => 'Format accepté : JPG, PNG, WEBP.',
            'photo.max'      => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        $admin = AdminProfile::getInstance();

        // Supprimer l'ancienne photo si elle existe
        if ($admin->photo) {
            Storage::disk('public')->delete($admin->photo);
        }

        // Stocker la nouvelle photo
        $path = $request->file('photo')->store('admin', 'public');

        $admin->update(['photo' => $path]);

        return back()->with('success', 'Photo de profil mise à jour !');
    }

    /**
     * Supprimer la photo (remettre avatar)
     */
    public function deletePhoto()
    {
        $admin = AdminProfile::getInstance();

        if ($admin->photo) {
            Storage::disk('public')->delete($admin->photo);
            $admin->update(['photo' => null]);
        }

        return back()->with('success', 'Photo supprimée. Avatar par défaut restauré.');
    }
}