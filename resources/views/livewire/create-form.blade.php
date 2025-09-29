<div class="row justify-content-center mt-5 mx-0 mb-2">

    <div class="col-12 col-md-5 rounded border p-5 bg-form">
        @if (session('message'))
            <div class="alert alert-success text-center">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit="store">
            <div class="mb-3">
                <label class="form-label form-text">{{ __('ui.nome_dell_articolo') }}</label>
                <input type="text" class="form-control" wire:model="title">
                <span class="text-danger small fst-italic">
                    @error('title')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <div class="mb-3">
                <label class="form-label form-text">{{ __('ui.descrizione') }}</label>
                <input type="text" class="form-control" wire:model="body">
                <span class="text-danger small fst-italic">
                    @error('body')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <div class="mb-3">
                <label class="form-label form-text">{{ __('ui.prezzo') }}</label>
                <input type="number" class="form-control" wire:model="price">
                <span class="text-danger small fst-italic">
                    @error('price')
                        {{ $message }}
                    @enderror
                </span>
            </div>
            <div class="mb-3">
                <label class="form-label form-text">{{ __('ui.seleziona_categoria') }}</label>
                <select id="" wire:model="category" class="form-select form-select-width ">
                    <option class="form-text-dark" value="">{{ __('ui.seleziona_categoria') }}</option>
                    @foreach ($categories as $category)
                        <option class="form-text-dark" value="{{ $category->id }}">
                            {{ __('ui.' . $category->name) }}
                        </option>
                    @endforeach
                </select>
                <div class="text-danger small fst-italic">
                    @error('category')
                        {{ $message }}
                    @enderror
                </div>
            </div>
            {{-- Inserimento immagini --}}
            <div class="mb-3">
                <input type="file" wire:model.live="temporary_images" multiple class="form-control shadow @error('temporary_images.') is-invalid @enderror" placeholder="Img/">

                @error('temporary_images.')
                    <p class="fst-italic text-danger">{{ $message }}</p>
                @enderror
            </div>
            <span class="text-danger small fst-italic">
                @error('images')
                    {{ $message }}
                @enderror
            </span>

            <div class="d-flex justify-content-end">
                <button type="submit" class="bga form-text-btn btn-form rounded p-2">{{ __('ui.crea_annuncio') }}</button>
            </div>
            @if (!empty($images))
                {{-- @dd($images) --}}
                <div class="row">
                    <div class="col-12">
                        <p>Photo preview:</p>
                        <div class="row rounded shadow py-4">
                            @foreach ($images as $key => $image)
                                <div class="col d-flex flex-column align-items-center my-3">
                                    <div class="img-preview mx-auto border shadow rounded position-relative" style="background-image: url('{{ $image->temporaryUrl() }}');">
                                        <button type="button" class="btn btn-danger position-absolute delete-button" wire:click="removeImage({{ $key }})">X</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </form>


    </div>



</div>
