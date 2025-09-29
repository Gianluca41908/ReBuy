<?php

namespace App\Livewire;

use App\Models\Announce;
use Livewire\Component;

class AnnounceShow extends Component
{
    public $announce;
    public $selectedImage;


    public function mount(){
        $this->selectedImage = $this->announce->images->first();
    }

    public function selectImage($imageId){
        $this->selectedImage = $this->announce->images->find($imageId);
    }
    public function render()
    
    {
        
        return view('livewire.announce-show');
    }

    
}
