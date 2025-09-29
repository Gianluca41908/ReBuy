<x-layout title="{{ __('ui.tutti_gli_annunci_in') }} {{ __('ui.' . $category->name) }}">
    <section class="d-flex flex-wrap justify-content-center text-center w-100 gap-3">
        @foreach ($announces as $announce)
            <div class="card m-1 bgs" style="width: 18rem;">
                <img src="{{ $announce->images->first()->getUrl(1800, 1200) }}" alt="immagine card" style="height: 12rem"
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
    </section>
</x-layout>
