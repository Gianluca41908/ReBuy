<x-layout title="">

    <div class="section">
        <div class="container">
            <div class="row full-height justify-content-center">
                <div class="col-12 text-center mt-4 mt-md-0 py-0 py-md-5">
                    <div class="section pb-5 text-center">
                        <h6 class="h6-auth mb-0 pb-3"><span class="span-auth">{{__('ui.accedi')}}</span><span
                                class="span-auth">{{__('ui.registrati')}}</span></h6>
                        <input class="checkbox" type="checkbox" id="reg-log" name="reg-log" value="1" {{ old('reg-log') ? 'checked' : '' }} />
                        <label class="my-0 py-0" for="reg-log"></label>
                        <div class="card-3d-wrap mx-auto my-3">
                            <div class="card-3d-wrapper">
                                <form class="card-front" method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <input type="hidden" name="reg-log" id="reg-log-hidden-login" value="{{ old('reg-log', 0) }}">
                                    <div class="center-wrap">
                                        <div class="section text-center">
                                            <div class="form-group">
                                                <input type="email" name="email" class="form-style"
                                                    placeholder="Email" id="logemail" autocomplete="off" value="{{ old('email') }}">
                                                <i class="input-icon uil uil-at"></i>
                                            </div>
                                            <div class="form-group mt-2">
                                                <input type="password" name="password" class="form-style"
                                                placeholder="Password" id="logpass" autocomplete="off">
                                                <i class="input-icon uil uil-lock-alt"></i>
                                            </div>
                                            @error('email')
                                                <div class="mt-2 text-danger py-1 alert alert-danger">{{ $message }}</div>
                                            @enderror
                                            <button type="submit" class="btn-auth mt-4 a-auth">{{__('ui.accedi')}}</button>
                                        </div>
                                    </div>
                                </form>
                                <form class="card-back" method="POST" action="{{ route('register') }}">
                                    @csrf
                                    <input type="hidden" name="reg-log" id="reg-log-hidden-register" value="{{ old('reg-log', 0) }}">
                                    <div class="center-wrap">
                                        <div class="section text-center">
                                            <div class="form-group">
                                                <input type="text" name="name" class="form-style"
                                                    placeholder="Username" id="logname" autocomplete="off" value="{{ old('name') }}">
                                                <i class="input-icon uil uil-user"></i>
                                            </div>
                                            @error('name')
                                                <div class="mt-2 text-danger py-1 alert alert-danger">{{ $message }}</div>
                                            @enderror
                                            <div class="form-group mt-2">
                                                <input type="email" name="email" class="form-style"
                                                    placeholder="Email" id="logemail" autocomplete="off" value="{{ old('email') }}">
                                                <i class="input-icon uil uil-at"></i>
                                            </div>
                                            @error('email')
                                                <div class="mt-2 text-danger py-1 alert alert-danger">{{ $message }}</div>
                                            @enderror
                                            <div class="form-group mt-2">
                                                <input type="password" name="password" class="form-style"
                                                    placeholder="Password" id="logpass" autocomplete="off">
                                                <i class="input-icon uil uil-lock-alt"></i>
                                            </div>
                                            <div class="form-group mt-2">
                                                <input type="password" name="password_confirmation" class="form-style"
                                                    placeholder="{{__('ui.conferma_password')}}" id="logpass" autocomplete="off">
                                                <i class="input-icon uil uil-lock-alt"></i>
                                            </div>
                                            @error('password')
                                                <div class="mt-2 text-danger py-1 alert alert-danger">{{ $message }}</div>
                                            @enderror
                                            <button type="submit" class="btn-auth mt-4 a-auth">{{__('ui.registrati')}}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</x-layout>
