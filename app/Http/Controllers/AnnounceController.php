<?php

namespace App\Http\Controllers;

use App\Models\Announce;
use App\Models\Category;
use Illuminate\Http\Request;


class AnnounceController extends Controller
{
    public function create(){
        return view('announce.create');
    }

    public function index(){
        $announces = Announce::where('is_accepted', true)->orderBy('created_at', 'desc')->get();
        return view('announce.index', compact('announces'));
    }

    public function indexCategory(Category $category){
        $announces = $category->announces()->where('is_accepted', true)->orderBy('created_at', 'desc')->get();
        return view('announce.index-category', compact('announces', 'category'));
    }

    public function myIndex(){
        $announces = auth()->user()->announces()->orderBy('created_at', 'desc')->get();
        return view('announce.my-index', compact('announces'));
    }

    public function show(Announce $announce){
        return view('announce.show', compact('announce'));
    }

    public function destroy(Announce $announce){
        $announce->delete();
        return redirect()->route('announce.my-index');
    }
}
