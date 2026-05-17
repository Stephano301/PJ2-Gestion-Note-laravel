<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Marquer une notification comme lue
    public function marquerLue(Notification $notification)
    {
        $notification->update(['lu' => true]);

        if ($notification->lien) {
            return redirect($notification->lien);
        }

        return back();
    }

    // Marquer toutes comme lues
    public function marquerToutesLues()
    {
        Notification::where('lu', false)->update(['lu' => true]);
        return back()->with('success', 'Toutes les notifications ont été lues.');
    }

    // Supprimer une notification
    public function supprimer(Notification $notification)
    {
        $notification->delete();
        return back();
    }

    // Supprimer toutes
    public function supprimerToutes()
    {
        Notification::truncate();
        return back()->with('success', 'Notifications supprimées.');
    }
}