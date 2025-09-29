<?php

namespace App\Livewire;

use Livewire\Component;
use App\Jobs\RemoveFaces;
use App\Jobs\ResizeImage;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Jobs\GoogleVisionLabelImage;
use App\Jobs\GoogleVisionSafeSearch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;


class CreateForm extends Component
{
    use WithFileUploads;
    #[Validate('required', message: "Il nome dell'articolo è obbligatorio")]
    #[Validate('min:3', message: "Il nome dell'articolo deve avere almeno 3 caratteri")]
    public $title;

    #[Validate('required', message: "La descrizione dell'articolo è obbligatoria")]
    #[Validate('min:10', message: "La descrizione dell'articolo deve avere almeno 10 caratteri")]
    public $body;

    #[Validate('required', message: "Il prezzo dell'articolo è obbligatorio")]
    #[Validate('numeric', message: "Il prezzo dell'articolo deve essere un numero")]
    #[Validate('max:999999.99', message: "Il prezzo dell'articolo è troppo alto")]
    public $price;

    #[Validate('required', message: "La categoria dell'articolo è obbligatoria")]
    public $category;

    #[Validate('required', message: "Almeno un'immagine è obbligatoria")]
    public $images = [];
    public $temporary_images = [];


    public function store()
    {
        $this->validate();
        $announce = auth()->user()->announces()->create([
            'title' => $this->title,
            'body' => $this->body,
            'price' => $this->price,
            'category_id' => $this->category,

        ]);

        if (count($this->images) > 0) {
            foreach ($this->images as $image) {
                $newFileName="announces/{$announce->id}";
                $newImage=$announce->images()->create(['path'=>$image->store($newFileName, 'public')]);
                // dispatch(new ResizeImage($newImage->path, 1800, 1200));
                // dispatch(new GoogleVisionSafeSearch($newImage->id));
                // dispatch(new GoogleVisionLabelImage($newImage->id));
                RemoveFaces::withChain([
                    new ResizeImage($newImage->path, 1800, 1200),
                    new GoogleVisionSafeSearch($newImage->id),
                    new GoogleVisionLabelImage($newImage->id)
                ])->dispatch($newImage->id);

                // $announce->images()->create(['path' => $image->store('images', 'public')]);
            }
            File::deleteDirectory(storage_path('/app/livewire-tmp'));
        }

        session()->flash('message', 'Annuncio creato correttamente');
        $this->reset();
    }

    public function updatedTemporaryImages()
    {
        if ($this->validate([
            'temporary_images.*' => 'image|max:4096',
            'temporary_images' => 'required|max:6'
        ])) {
            foreach ($this->temporary_images as $image) {
                $this->images[] = $image;
            }
        }
    }

    public function removeImage($key)
    {
        if (in_array($key, array_keys($this->images))) {
            unset($this->images[$key]);
        }
    }


    public function render()
    {
        return view('livewire.create-form');
    }
}
