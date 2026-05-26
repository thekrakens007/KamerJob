    <ul>

        <li><a href="/" class="active">Acceuil</a></li>

        <li class="dropdown"><a href="#"><span>A propos</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
                <li><a href="/about">A propos de nous</a></li>
                <!-- <li><a href="/team">Team</a></li> -->
                <li><a href="/testimonials">Temoignages</a></li>
            </ul>
        </li>

        <li><a href="/services">Categories</a></li>
        {{-- <li><a href="/portfolio">Portfolio</a></li>
        <li><a href="/pricing">Pricing</a></li> --}}
        <li><a href="{{ route('offre_emplois.index') }}">liste des offres</a></li>
        <li><a href="/contact">Contact</a></li>
        @if (Route::has('login'))
            @auth
                <li>
                    <a href="{{ url('/dashboard') }}">Tableau de board</a>
                </li>
            @else
                <li>
                    <a href="{{ route('login') }}">Connexion</a>
                </li>
                @if (Route::has('register'))
                    <li>
                        <a href="{{ route('register') }}">Inscription</a>
                    </li>
                @endif
            @endauth
        @endif

        <!-- <li><a href="{{ route('admin.login') }}">Admin</a></li> -->

    </ul>

    <i class="bi bi-list mobile-nav-toggle"></i>
