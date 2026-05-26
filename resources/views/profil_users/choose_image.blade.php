<x-app-layout>
    <link href="{{asset('css_form.css')}}" rel="stylesheet">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class=" flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
                        <!-- <a href="/">
                            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                        </a> -->
                    </div>
                    <div class="container">
                    <section id="breadcrumbs" class="breadcrumbs">
                                <div class="container">

                                    <div class="d-flex justify-content-between align-items-center">
                                            <h2>Modifier votre image de profil</h2>

                                        </div>

                                    </div>
                     </section><br><br>
                        <form action="{{ route('image.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                         <label for="image">parcourir</label> <input type = "file" name="image" >
                            <button type="submit" class="btn btn-success">Modifier</button>


                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
