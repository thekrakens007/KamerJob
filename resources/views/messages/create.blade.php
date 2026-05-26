@extends('layouts.app')

@section('content')
<html>
<head>
    <title>Create a new message</title> <!-- Ajouter le lien vers Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h1>Create a new message</h1> <a href="{{ route('messages.index') }}" class="btn btn-secondary">Back to messages</a>
        <form action="{{ route('messages.store') }}" method="POST">
            @csrf
            <div class="form-group">
                Conversation entre: {{ $conversation->Utilisateur1->nom }} et {{ $conversation->Utilisateur2->nom }}
                <input type="hidden" name="conversation" value="{{ $conversation }}" id="conversation_id" class="form-control">
            </div>
            <div class="form-group">
                <label for="utilisateur_id">destinataire:</label>
                <input  name="utilisateur_id" value="{{ $conversation->Utilisateur2->nom }}" id="utilisateur_id" class="form-control" disabled>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea name="message" id="message" class="form-control">
                    </textarea>
            </div>

            <button type="submit" class="btn btn-primary">envoyer</button>
        </form>
    </div>
</body>
</html>
@endsection

