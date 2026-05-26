<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

//Importation des classes pour le mail
use App\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\MessageGoogle;
use App\Models\User as ModelsUser;

use App\Models\Message;
use App\Models\OffreEmploi;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Afficher la liste des messages de l'utilisateur connecté
    public function index()
    {
        // Récupérer l'id de l'utilisateur courant
        $user_id = auth()->user()->id;

        // Récupérer les messages reçus par l'utilisateur courant
        $messages_received = Message::where('receiver_id', $user_id)->get();

        // Récupérer les messages émis par l'utilisateur courant
        $messages_sent = Message::where('sender_id', $user_id)->get();
        // Retourner la vue avec les messages reçus et émis
        return view('messages.message', compact('messages', 'receiver','Allmessages'));
    }

    // Enregistrer un nouveau message dans la base de données
    public function store(Request $request)
    {
        // Valider les données du formulaire
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:255',
        ]);

        // Créer le message avec les données validées
        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->input('receiver_id'),
            'message' => $request->message,
            'date_envoie' => now(),
        ]);
        // Rediriger vers la liste des messages avec un message de succès
        return redirect()->route('messages.show',$request->input('receiver_id'))->with('success', 'Message envoyé avec succès !');
    }

    // Afficher le détail d'un message
    public function show($id)
    {
        $sender = session()->get('usercourant');
        $lastmessage = Message::where('sender_id', $sender->id)->orWhere('receiver_id', $sender->id)->orderBy('date_envoie', 'desc')->first();
        if($id!=0){
        $receiver = AuthUser::findOrFail($id);
       }else{
        $receiver=$sender;
        }
        $user_id = auth()->user()->id;
        session()->put('receiver',$receiver);
        // Vérifier que l'utilisateur connecté est le destinataire ou l'expéditeur du message

        $messages = Message::where('receiver_id', $id)->where('sender_id', $sender->id)->orWhere('receiver_id', $sender->id)->where('sender_id', $id)->get();
        $Allmessages = $sender->received_messages()->orderBy('date_envoie', 'desc')->get()->unique('sender_id');
        // Renvoyer la vue avec les données
        return view('messages.message', compact('messages', 'receiver','Allmessages'));

    }

    // Supprimer un message de la base de données
    public function destroy($id)
    {
        $message=Message::findOrFail($id);
        // Vérifier que l'utilisateur connecté est le destinataire ou l'expéditeur du message
        if ($message->sender_id != auth()->id() && $message->receiver_id != auth()->id()) {
            abort(403, 'Vous n\'avez pas le droit de supprimer ce message.');
        }

        // Supprimer le message de la base de données
        $message->delete();
        $employeur=session()->get('receiver');

        // Rediriger vers la liste des messages avec un message de succès
        return redirect()->route('messages.show',$employeur->id)->with('success', 'Message envoyé avec succès !');
    }




}
