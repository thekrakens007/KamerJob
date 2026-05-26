<!-- Afficher le contenu et la date du message -->
{{ $message->message }} <br>
le: ({{ $message->date_envoie }})

<!-- Afficher les actions possibles sur le message -->
<a href="{{ route('messages.show', $message->id ) }}">Voir</a>
<form action="{{ route('messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce message ?');">
    @csrf
    @method('DELETE')
    <button type="submit">Supprimer</button>
</form>

<!-- Appliquer un style CSS pour aligner le message à droite -->
<style>
    li {
        text-align: right;
    }
</style>
