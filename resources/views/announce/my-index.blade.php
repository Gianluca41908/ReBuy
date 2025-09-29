<x-layout title="{{ __('ui.i_miei_annunci') }}">
    <section class="d-flex flex-wrap justify-content-center text-center w-100 gap-3">
        @foreach ($announces as $announce)
            <div class="card m-1 bgs" style="width: 18rem;">
                <img src="{{ $announce->images->first()->getUrl(1800, 1200) }}" alt="immagine card" style="height: 12rem" class="card-img-top">
                <div class="card-body text-dark">
                    <h5 class="card-title text-truncate">{{ $announce->title }}</h5>
                    <h5>{{ number_format($announce->price, 2, ',', '.') }} €</h5>
                    <span class="text-dark">{{ __('ui.categoria') }}: </span>{{ __('ui.' . $announce->category->name) }}
                    <div class="text-dark mt-2">
                        {{__('ui.stato')}}:
                        @if ($announce->is_accepted === null)
                            <span class="text-warning">{{__('ui.in_attesa')}}</span>
                        @elseif ($announce->is_accepted == true)
                            <span class="text-success">{{__('ui.accettato')}}</span>
                        @else
                            <span class="text-danger">{{__('ui.rifiutato')}}</span>
                        @endif
                    </div>
                    <div class="mt-2 text-end">
                        <form action=" {{ route('announce.destroy', $announce) }}" method="POST">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="btn"><i class="bi bi-trash text-danger fs-4"></i></button>
                        </form>
                    </div>
                    
                </div>
            </div>
        @endforeach
    </section>
</x-layout>