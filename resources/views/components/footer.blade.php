<!-- Footer -->
<footer class="bgs text-dark pt-3 mt-5">

    <div class="row justify-content-evenly w-100">
        <div class="col-6 col-md-3">
            <ul class="text-dark">
                <li class="text-dark list-unstyled fw-bold">ReBuy</li>
                <li class="text-dark list-unstyled">Bari</li>
                <li class="text-dark list-unstyled">Via del re, 10</li>
                <li class="text-dark list-unstyled">P.IVA 0777854826</li>
            </ul>
        </div>

        <div class="d-none d-md-flex col-md-3 d-flex align-items-end justify-content-center ">
            <div class="text-center p-3 tf">
                © 2025 Copyright:
                <a class="text-dark" href="#">ReBuy.king</a>
            </div>
        </div>


        <div class="col-6 col-md-3 text-end">
            <ul>
                <li class="text-dark list-unstyled fw-bold">{{__('ui.lavora_con_noi')}}</li>
                @if (Auth::user() && Auth::user()->is_revisor)
                <li class="list-unstyled text-dark">{{__('ui.accedi_all')}}<a class="text-dark" href="{{route('revisor.index')}}">{{__('ui.area_riservata')}}</a></li>
                @else
                <li class="text-dark list-unstyled">{{__('ui.vuoi_diventare_revisore')}}</li>
                <li class="text-dark list-unstyled">{{__('ui.clicca_il_link')}}:</li>
                @guest
                    <li class="text-dark list-unstyled"><a class="tf" href="{{route('login')}}">{{__('ui.accedi')}}</a> {{__('ui.per_mostrare_il_link')}}</li>
                @endguest
                    @if (Auth::user() && !Auth::user()->is_revisor)
                    <li class="text-dark list-unstyled"><a class=" tf" href="{{ route('become.revisor') }}">{{__('ui.diventa_revisore')}}</a></li>
                @endif
                @endif
            </ul>
        </div>

        <div class="col-12 d-flex align-items-end justify-content-center d-flex d-md-none">
            <div class="text-center p-3 tf">
                © 2025 Copyright:
                <a class="text-dark" href="#">ReBuy.king</a>
            </div>
        </div>
    </div>
    <!-- Grid container -->
    {{-- @if (Auth::user() && !Auth::user()->is_revisor)
        <div class="text-dark">
            <h5>Vuoi diventare revisore?</h5>
            <p>Cliccando il bottone sottostante puoi diventare revisore</p>
            <a href="{{ route('become.revisor') }}" class="btn btn-secondary bgf mb-4">Diventa Revisore</a>
        </div>
    @endif --}}

</footer>
<!-- Footer -->
