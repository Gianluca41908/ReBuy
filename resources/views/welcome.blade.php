<x-layout title='ReBuy'>
    @if (session('message'))
        <div class="row justify-content-center w-100">
            <div class="alert alert-success col-12 col-md-4 text-center">

                {{ session('message') }}
            </div>
        </div>
    @endif
    <div class="d-flex justify-content-center align-items-center mb-3">
        <form class="d-flex" action="{{ route('announce.search') }}" role="search" method="GET">
        @csrf
        <div class="d-flex">
            <input type="search" name="query" class="form-control input-search input-search-home"
                placeholder="{{ __('ui.cerca_annuncio') }}" aria-label="Search" value="{{ request('query') }}">
            <button type="submit" class="btn ms-2 btn-search"><i class="icon-search bi bi-search"></i></button>
        </div>
    </form>
    </div>

    @auth
        <div class=" d-flex d-md-none justify-content-center text-center mb-3">
            <a href="{{ route('announce.create') }}" class="text-decoration-none">
                <div class="card m-1" style="width: 18rem;">
                    <div class="card-body">
                        <i class="bi bi-plus-circle ta display-4 mb-5"></i>
                        <h5 class="card-title mt-4 fw-bold">{{ __('ui.crea_un_annuncio') }}</h5>
                    </div>
                </div>
            </a>
        </div>
    @endauth

    <section class=" text-center w-100 mb-2">
        @if (count($announces) >= 1)
            <h3 class="my-3">{{ __('ui.ultimi_annunci') }}</h3>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                @foreach ($announces as $announce)
                    <div class="card m-1 bgs overflow-hidden" style="width: 18rem;">
                        {{-- @dd($announce->images->first()->getUrl(1800, 1200)) --}}
                        <img src="{{ $announce->images->first()->getUrl(1800, 1200) }}" style="height: 12rem" alt=""
                            class="card-img-top">
                        <div class="card-body text-dark">
                            <h5 class="card-title text-truncate">{{ $announce->title }}</h5>
                            <h5>{{ number_format($announce->price, 2, ',', '.') }} €</h5>
                            <span class="text-dark">{{ __('ui.categoria') }}: </span><a
                                href="{{ route('announce.index-category', $announce->category) }}"
                                class="ta text-decoration-none">{{ __('ui.' . $announce->category->name) }}</a>
                            <div class="mt-2">
                                <a href="{{ route('announce.show', $announce) }}"
                                    class="btn btn-hover bgf ts">{{ __('ui.dettagli') }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @endif
    </section>

    @auth
        <div class=" d-none d-md-flex justify-content-center text-center mb-3">
            <a href="{{ route('announce.create') }}" class="text-decoration-none">
                <div class="card m-1 bgs" style="width: 18rem;">
                    <div class="card-body">
                        <i class="bi bi-plus-circle ta display-4 mb-5"></i>
                        <h5 class="card-title mt-4 fw-bold text-dark">{{ __('ui.crea_un_annuncio') }}</h5>
                    </div>
                </div>
            </a>
        </div>
    @endauth

</x-layout>
