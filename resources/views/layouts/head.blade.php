<head>

    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Kamerjob') }}</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

<!-- Lier jQuery depuis un CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="{{ asset('js/jquery.js') }}"></script>

    <!-- Favicons -->
    <link href="{{  url('assets/img/favicon.png') }}" rel="icon">
    <link href="{{  url('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
    <!-- Google Fonts -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Vendor CSS Files -->
    <link href="{{  url('assets/vendor/animate.css/animate.min.css') }}" rel="stylesheet">
    <link href="{{  url('css/message.css') }}" rel="stylesheet">
    <link href="{{  url('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{  url('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{  url('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{  url('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{  url('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{  url('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{  url('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script src="https://js.pusher.com/beams/1.0/push-notifications-cdn.js"></script>
    <script src="{{ asset('js/chatify.js') }}"></script>
    <!-- <link rel="stylesheet" href="https://bootswatch.com/api/5.json"> -->
    <!-- Template Main CSS File -->
    <link href="{{  url('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{  url('css/message.css') }}" rel="stylesheet">

    <!-- Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<!-- resources/views/layouts/app.blade.php -->
<script src="{{  url('assets/vendor/aos/aos.js') }}"></script>


<!-- Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
