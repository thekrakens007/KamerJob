
<x-app-layout>
    <p class="centre">

    <img src="{{ asset('images_profil/' .Auth::user()->profile->image) }}" class="size centre">
        <a href="{{route('image.edit')}}">modifier</a>
    </p>
    <style>
    .size{
                width:400px;;
            height:400px; 
            }
           
    .centre{
        text-align: top center;
    }
    </style>
   
</x-app-layout>