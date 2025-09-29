<?php

namespace App\Http\Controllers;

use App\Models\Announce;
use Illuminate\Http\Request;

class PublicController extends Controller
{

    public function home()

    {
        $announces = Announce::where('is_accepted', true)->orderBy('created_at', 'desc')->take(4)->get();
        return view('welcome', compact('announces') );
    }

    public function searchAnnounces(Request $request){
        $query = $request->input('query');
        $announces = Announce::search($query)->where('is_accepted' , true)->get();
        return view('announce.searched', ['announces'=> $announces, 'query' => $query]);
    }

    public function setLanguage($lang){
        session()->put('locale', $lang);
        return redirect()->back();
    }
}