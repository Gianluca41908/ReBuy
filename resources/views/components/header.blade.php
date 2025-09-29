<div class="container-fluid text-center">
    @if ($title == 'ReBuy')
        <h1 class="display-1 my-4 font-h1"><span class="ta">Re</span>Buy</h1>
    @elseif($title == '')
    @else
        <h1 class="display-5 my-4">{{ $title }}</h1>
    @endif
</div>
