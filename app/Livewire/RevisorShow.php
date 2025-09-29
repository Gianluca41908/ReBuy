<?php

namespace App\Livewire;

use Livewire\Component;

class RevisorShow extends Component
{

    public $announces_to_check;
    public $selectedImage;

    public function mount()
    {
        $this->selectedImage = $this->announces_to_check->images[0]->path;
    }

    public function selectImage($image)
    {
        $this->selectedImage = $image;
    }

    public function render()
    {
        return view('livewire.revisor-show');
    }
}
