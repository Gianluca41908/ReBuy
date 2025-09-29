<nav class="navbar navbar-expand-lg bgs p-0 py-2 py-md-0">
    <div class="container-fluid">
        <a class="navbar-brand font-h1 fs-2 tf text-dark" href="{{ route('home') }}"><span class="ta">Re</span>Buy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="bi bi-list tf burger-icon"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active text-dark" aria-current="page"
                        href="{{ route('home') }}">{{ __('ui.home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('announce.index') }}">{{ __('ui.annunci') }}</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-dark" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        {{ __('ui.categorie') }}
                    </a>
                    <ul class="dropdown-menu bgs">
                        @foreach ($categories as $category)
                            <li>
                                <a class="dropdown-item text-dark"
                                    href="{{ route('announce.index-category', $category) }}">
                                    {{ __('ui.' . $category->name) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                @guest
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('ui.ciao_utente') }}
                        </a>
                        <ul class="dropdown-menu bgs">
                            <li>
                                <a class="dropdown-item text-dark" href="{{ route('login') }}">
                                    {{ __('ui.accedi_registrati') }}
                                </a>
                            </li>
                        </ul>
                    </li>
                @else
                    @if (Auth::user()->is_revisor)
                        <li class="nav-item">
                            <a class="nav-link position-relative text-dark" href="{{ route('revisor.index') }}">
                                {{ __('ui.area_revisore') }}
                                @if  (\App\Models\Announce::toBeRevisedCount() > 0)
                                        <span
                                            class="position-absolute  start-10 start-md-100 translate-middle badge rounded-pill bg-danger">
                                            {{ \App\Models\Announce::toBeRevisedCount() }}
                                        </span>
                                @endif
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-dark" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('ui.ciao') }} {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu bgs">
                            <li>
                                <a class="dropdown-item text-dark" href="{{ route('announce.create') }}">
                                    {{ __('ui.crea_annuncio') }}
                                </a>
                            </li>
                                <li>
                                    <a class="dropdown-item text-dark" href="{{ route('announce.my-index') }}">
                                        {{ __('ui.i_miei_annunci') }}
                                    </a>
                                </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <li><button class="dropdown-item text-danger" type="submit">{{ __('ui.logout') }}</button>
                                </li>
                            </form>
                        </ul>
                    </li>
                @endguest

            </ul>

            <form class="d-flex ms-auto" action="{{ route('announce.search') }}" role="search" method="GET">
                @csrf
                <div class="d-flex">
                    <input type="search" name="query" class="form-control input-search"
                        placeholder="{{ __('ui.cerca_annuncio') }}" aria-label="Search"
                        value="{{ request('query') }}">
                    <button type="submit" class="btn ms-2 btn-search me-2"><i
                            class="icon-search bi bi-search"></i></button>
                </div>
            </form>

            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle px-0 px-md-4 py-2 py-md-0 text-dark" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    {{ __('ui.seleziona_lingua') }}
                </a>
                <ul class="dropdown-menu bgs">
                    <x-_locale lang="it" />
                    <x-_locale lang="en" />
                    <x-_locale lang="fr" />
                </ul>
            </div>

            {{-- <button class="theme-toggle" onclick="toggleTheme()">
                <span class="icon sun-icon">☀️</span>
                <span class="icon moon-icon">🌙</span>
                <span id="toggle-text">Light Mode</span>
            </button> --}}
            <div class="d-flex align-items-center">
                <div class="toggle toggle--daynight">
                    <input type="checkbox" id="toggle--daynight" class="toggle--checkbox" onclick="toggleTheme()">
                    <label class="toggle--btn" for="toggle--daynight"><span class="toggle--feature"></span></label>
                    
                </div>
            </div>

</nav>
