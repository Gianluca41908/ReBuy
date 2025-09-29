<x-layout title="{{__('ui.area_revisore')}}">
    @if (session('message'))
        <div class="row justify-content-center w-100">
            <div class="alert alert-success col-12 col-md-4 text-center">
                {{ session('message') }}
            </div>
        </div>
    @endif
    @if ($announces_to_check)
        @livewire('revisor-show', ['announces_to_check' => $announces_to_check])
    @else
        <h2 class="text-center my-5">{{ __('ui.non_ci_sono_annunci_da_revisionare') }}</h2>
    @endif
    </section>
</x-layout>
