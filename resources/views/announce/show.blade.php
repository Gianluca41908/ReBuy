<x-layout title="{{$announce->title}}">
    
    {{-- <x-card cardtitle="{{$announce->title}}" cardprice="{{$announce->price}}" cardcategory="{{$announce->category->name}}"/> --}}
    @livewire('announce-show', ['announce'=>$announce])
</x-layout>