<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Announce;
use App\Mail\BecomeRevisor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Artisan;

class RevisorController extends Controller
{
    
    public function index(){
        $images = 
        $announces_to_check = Announce::where('is_accepted', null)->first();
        return view('revisor.index', compact('announces_to_check'));
    }

    public function accept(Announce $announce){
        $announce->setAccepted(true);
        return redirect()->back()->with('message', 'Annuncio accettato con successo');
    }

    public function reject(Announce $announce){
        $announce->setAccepted(false);
        return redirect()->back()->with('message', 'Annuncio rifiutato con successo');
    }

    public function becomeRevisor(){
        Mail::to('admin@rebuy.king')->send(new BecomeRevisor(Auth::user()));
        return redirect()->route('home')->with('message', 'La tua richiesta è stata inviata con successo');
    }

    public function makeRevisor(User $user){
        Artisan::call('app:make-user-revisor', ['email' => $user->email]);
        return redirect()->back();
    }
}
