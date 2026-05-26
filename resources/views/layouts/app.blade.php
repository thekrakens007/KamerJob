<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')

<body class="font-sans antialiased">

    @include('layouts.header')

    <main id="main">

        <!-- ======= Breadcrumbs ======= -->
        <section class="navigation">
            <div class="navig">

                @include('layouts.navigation')
            </div>
            <div data-aos="fade-up">

                {{ $slot }}
            </div>

        </section>
        <!-- Page Content -->

    </main>
    @include('layouts.footer')
</body>

</html>
