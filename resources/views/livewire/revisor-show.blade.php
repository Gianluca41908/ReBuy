<div class="row g-0 m-0 d-flex justify-content-center">
    @if ($announces_to_check->images->count())

        <div class="col-12 col-md-5 p-2  main-detail-img">
            <img class="img-fluid rounded show-big-preview" src="{{ Storage::url($selectedImage) }}" alt="">

            <div class="d-flex flex-wrap my-0 mt-3 justify-content-start">
                @foreach ($announces_to_check->images as $key => $image)
                    <div class="col-4 col-md-3 cont">
                        <img class="img-cover show-mini-preview rounded" src="{{ $image->getUrl(1800, 1200) }}"
                            wire:mouseover="selectImage('{{ $image->path }}')"
                            alt="Immagine {{ $key + 1 }} dell'articolo {{ $announces_to_check->title }} "
                            style="cursor:pointer">
                        <div class="row justify-content-between m-0 p-0">

                            <div class="col-12 m-0 mb-2 p-0">
                                <div class="card-body">
                                    <a class="dropdown-toggle ts text-decoration-none" data-bs-toggle="dropdown"
                                        role="button">
                                        <h5 class="card-title">Ratings</h5>
                                    </a>
                                    <div class="dropdown-menu  p-2">
                                        <div class="row justify-content-center">
                                            <div class="col-2">
                                                <div class="text-center mx-auto {{ $image->adult }}"></div>
                                            </div>
                                            <div class="col-10 form-text-dark">Adult</div>
                                        </div>
                                        <div class="row justify-content-center">
                                            <div class="col-2">
                                                <div class="text-center mx-auto {{ $image->violence }}"></div>
                                            </div>
                                            <div class="col-10 form-text-dark">Violence</div>
                                        </div>
                                        <div class="row justify-content-center">
                                            <div class="col-2">
                                                <div class="text-center mx-auto {{ $image->spoof }}"></div>
                                            </div>
                                            <div class="col-10 form-text-dark">Spoof</div>
                                        </div>
                                        <div class="row justify-content-center">
                                            <div class="col-2">
                                                <div class="text-center mx-auto {{ $image->racy }}"></div>
                                            </div>
                                            <div class="col-10 form-text-dark">Racy</div>
                                        </div>
                                        <div class="row justify-content-center">
                                            <div class="col-2">
                                                <div class="text-center mx-auto {{ $image->medical }}"></div>
                                            </div>
                                            <div class="col-10 form-text-dark">Medical</div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-12 m-0 p-0">
                                <a class="dropdown-toggle ts text-decoration-none" data-bs-toggle="dropdown"
                                    role="button">
                                    <h5 class="card-title">Labels</h5>
                                </a>
                                <div class="dropdown-menu  p-2">
                                    @if ($image->labels)
                                        @foreach ($image->labels as $label)
                                            #{{ $label }}
                                        @endforeach
                                    @else
                                        <p>No labels</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>


    @endif
    <div class="col-12 col-md-3 p-0 m-0 ps-3">
        <h2>{{ __('ui.titolo') }}: <br>{{ $announces_to_check->title }}</h2>
        <p>{{ __('ui.descrizione') }}: <br>{{ $announces_to_check->body }}</p>
        <p>{{ __('ui.prezzo') }}: <br>{{ number_format($announces_to_check->price, 2, ',', '.') }} €</p>
        <p>{{ __('ui.categoria') }}: <br>{{ __('ui.' . $announces_to_check->category->name) }}</p>
        <p>{{ __('ui.autore') }}: <br>{{ $announces_to_check->user->name }}</p>

        <div class="d-flex gap-3">
            <form method="POST" action="{{ route('accept', ['announce' => $announces_to_check]) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success btn-a">{{ __('ui.accetta') }}</button>
            </form>
            <form method="POST" action="{{ route('reject', ['announce' => $announces_to_check]) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-danger btn-r">{{ __('ui.rifiuta') }}</button>
            </form>
        </div>

    </div>

</div>
