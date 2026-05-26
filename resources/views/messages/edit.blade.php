<html>

<head>
    <title>Edit message</title>
</head>

<body>
    <h1>Edit message</h1> <a href="{{ route('messages.index') }}">Back to messages</a>
    <form action="{{ route('messages.update', $message->id) }}" method="POST"> @csrf
        @method('PUT') <label for="conversation_id">Conversation id:</label>
        <input type="text" name="conversation_id" id="conversation_id" value="{{ $message->conversation_id }}">
        <label for="utilisateur_id">Utilisateur id:</label>
        <input type="text" name="utilisateur_id" id="utilisateur_id" value="{{ $message->utilisateur_id }}">
        <label for="message">Message:</label>
        <textarea name="message" id="message">{{ $message->message }}</textarea>
        <label for="envoye_a">Envoyé à:</label>
        <input type="date" name="envoye_a" id="envoye_a" value="{{ $message->envoye_a }}">
        <button type="submit">Update</button>
    </form>
</body>

</html>


