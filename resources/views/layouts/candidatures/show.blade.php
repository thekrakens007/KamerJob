<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12" data-aos="fade-up">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <a href="/">
                            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                        </a>
                    </div>
                    <div class="container">
                        <h1>Détails de la candidature</h1>

                        <p><strong>Date:</strong> {{ $candidature->date_candidature }}</p>

                        <p><strong>Lettre de motivation:</strong></p>

                        {!! nl2br(e($candidature->lettre_motivation)) !!}
                        <p>CV: <a href="{{ asset('cvs/' .$candidature->cv) }}">Voir</a></p>

                        <p><strong>nom du candidat:</strong> {{ $candidature->User->profile->first_name }}</p>
                        <p><strong>nom de l'employeur:</strong> {{ $candidature->offreEmploi->user->name }}</p>
                        <p><strong>Titre de l'offre:</strong> {{ $candidature->OffreEmploi->titre }}</p>
                        <p><strong>Statut:</strong> {{ $candidature->status}}</p>

                        <a href="{{ route('user.candidatureuser') }}" class="btn btn-secondary">Retour à la liste des candidatures</a>
                        @if (session()->get('usercourant')->id==$candidature->offreEmploi->user->id)
                        <a href="{{ route('messages.show', $candidature->user->id) }}" class="btn btn-secondary">envoyer un message</a>
                        @else
                        <a href="{{ route('messages.show', $candidature->offreEmploi->User->id) }}" class="btn btn-secondary">envoyer un message</a>

                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>