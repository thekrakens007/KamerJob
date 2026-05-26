{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Messages
        </h2>
    </x-slot>

    <h1>Détails du message</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>le :{{ $message->date_envoie }}</h3>
                    </div>
                    <div class="card-body">
                        <p>De : {{ $message->sender->name }}</p>
                        <p>À : {{ $message->receiver->name }}</p>
                        <p>{{ $message->message }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <!-- Boutons pour modifier ou supprimer le message -->
            </div>
        </div>
    </div>
</x-app-layout>

 --}}

 <!-- chat.blade.php -->
 <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Messages
        </h2>
    </x-slot>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <!-- Inclure le fichier header.blade.php -->
            @include('layouts.header')
            <!-- Afficher le titre de la page -->
            <h1>Page de discussion</h1>
            <!-- Afficher la liste des messages -->
            <ul class="list-group">
                @foreach($messages as $message)
                <li class="list-group-item">
                    <!-- Afficher le nom de l'auteur du message -->
                    <strong>{{ $message->sender->name }}</strong>
                    <!-- Afficher le contenu du message -->
                    <p>{{ $message->message }}</p>
                    <!-- Afficher la date et l'heure du message -->
                    <small>{{ $message->date_envoie }}</small>
                </li>
                @endforeach
            </ul>
            <!-- Afficher le formulaire pour envoyer un nouveau message -->
            <form action="{{ route('messages.store') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="content">Votre message</label>
                    <textarea name="content" id="content" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Envoyer</button>
            </form>
            <!-- Inclure le fichier footer.blade.php -->
            @include('layouts.footer')
        </div>
    </div>
</div>
</x-app-layout>

