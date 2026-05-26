<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Messages
        </h2>
    </x-slot>

    <h1>Mes messages</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h2>Messages reçus</h2>
                <ul class="list-group">
                    @foreach($messages_received as $message)
                    <li class="list-group-item">
                            De : {{ $message->sender->name }}
                            <br>
                            le : {{ $message->date_envoie }}
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-md-4">
                <h2>Messages envoyés</h2>
                <ul class="list-group">
                    @foreach($messages_sent as $message)
                    <li class="list-group-item">
                            À : {{ $message->receiver->name }}
                            <br>
                            Objet : {{ $message->message }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>

