<div class="row g-0 m-0 d-flex justify-content-center">
    <div class="col-12 col-md-5 p-2  main-detail-img">
        <img class="img-fluid rounded show-big-preview" src="{{ $selectedImage->getUrl(1800, 1200) }}" alt="">

        <div class="d-flex flex-wrap my-0 mt-3 justify-content-start">
            @foreach ($announce->images as $image)
                <div class="col-4 col-md-3 cont">
                    <img class="img-cover show-mini-preview rounded" src="{{ $image->getUrl(1800, 1200) }}"
                        wire:mouseover="selectImage('{{ $image->id }}')" alt="" style="cursor:pointer">
                </div>
            @endforeach
        </div>

    </div>
    <div class="col-12 col-md-3 p-0 m-0 ps-3">
        <h2>{{ __('ui.titolo') }}: <br>{{ $announce->title }}</h2>
        <p>{{ __('ui.descrizione') }}: <br>{{ $announce->body }}</p>
        <p>{{ __('ui.prezzo') }}: <br>{{ number_format($announce->price, 2, ',', '.') }} €</p>
        <p>{{ __('ui.categoria') }}: <br><a class="ta text-decoration-none" href="{{ route('announce.index-category', $announce->category) }}">
                {{ __('ui.' . $announce->category->name) }}
            </a></p>
        <p>{{ __('ui.autore') }}: <br>{{ $announce->user->name }}</p>


    </div>

</div>
