@extends('layouts.app', ['class' => 'bg'])

@section('content')
    @include('layouts.headers.guest')

    <div class="container mt--6 pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">

                @if (session('status'))
                    <div class="card bg-secondary shadow border-0">
                        <div class="card-body">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('status') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif


                @if(config('settings.is_show_credentials',false))
                <script>
                    function loginAs(email) {
                        document.getElementById("email").value = email;
                        document.getElementById("password").value = "secret";
                        document.getElementById("loginForm").submit()
                    }
                </script>
                <div class="card bg-secondary shadow border-0">
                    <div class="card-body">
                        <div class="text-center text-muted mb-4">
                            <br />
                           <button type="button" onclick="loginAs('admin@example.com')" class="btn btn-outline-danger">Login as Admin</button><br /><br />
                           <button type="button" onclick="loginAs('owner@example.com')" class="btn btn-outline-success">Login as Owner</button><br /><br />




                            @if (config('app.isft'))
                                <button type="button" onclick="loginAs('driver@example.com')" class="btn btn-outline-info">Login as Driver</button><br /><br />
                                <button type="button" onclick="loginAs('client@example.com')" class="btn btn-outline-primary">Login as Client</button><br /><br />
                            @endif
                            @if (config('app.issd'))
                                <button type="button" onclick="loginAs('driver@example.com')" class="btn btn-outline-info">Login as Driver</button><br /><br />
                            @endif
                            @if (config('settings.is_pos_cloud_mode'))
                                <button type="button" onclick="loginAs('staff@example.com')" class="btn btn-outline-warning">Login as Staff</button><br /><br />
                            @endif
                            @if (config('app.isloyalty'))
                                <button type="button" onclick="loginAs('owner2@example.com')" class="btn btn-outline-success btn-sm">Login as Sport Shop (Owner)</button><br /><br />
                                <button type="button" onclick="loginAs('owner3@example.com')" class="btn btn-outline-success btn-sm">Login as Bland Jewelry (Owner)</button><br /><br />
                                <button type="button" onclick="loginAs('owner4@example.com')" class="btn btn-outline-success btn-sm">Login as Beauty Salon (Owner)</button><br /><br />
                                <button type="button" onclick="loginAs('client@example.com')" class="btn btn-outline-primary">Login as Client</button><br /><br />
                            @endif

                        </div>
                    </div>
                </div>
                @endif
                <br/>

                <div class="card bg-secondary shadow border-0">
                    <div class="card-body px-lg-5 py-lg-5">

                        @if((config('app.isft')|| isset($_GET['showCreate']))&&(strlen(config('settings.google_client_id'))>3||strlen(config('settings.facebook_client_id'))>3))
                            <div class="card-header bg-transparent pb-5">
                                <div class="text-muted text-center mt-2 mb-3"><small>{{ __('Sign in with') }}</small></div>
                                <div class="btn-wrapper text-center">

                                    @if (strlen(config('settings.google_client_id'))>3)
                                        <a href="{{ route('google.login') }}" class="btn btn-neutral btn-icon">
                                            <span class="btn-inner--icon"><img src="{{ asset('argonfront/img/google.svg') }}"></span>
                                            <span class="btn-inner--text">Google</span>
                                        </a>
                                    @endif

                                    @if (strlen(config('settings.facebook_client_id'))>3)
                                        <a href="{{ route('facebook.login') }}" class="btn btn-neutral btn-icon">
                                            <span class="btn-inner--icon"><img src="{{ asset('custom/img/facebook.png') }}"></span>
                                            <span class="btn-inner--text">Facebook</span>
                                        </a>
                                    @endif

                                </div>
                            </div>
                        @endif


                        <form id="loginForm" role="form" method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email Input -->
                            <div style="margin-bottom: 1.5rem;">
                                <div style="position: relative;">
                                    <div style="position: absolute; top: 50%; left: 0; transform: translateY(-50%); padding-left: 1rem; z-index: 10; color: #20B2AA;">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <input id="email"
                                        style="width: 100%; padding: 0.75rem 1rem 0.75rem 3rem; border: 2px solid #E0FFFF; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 1rem; background: #F8F9FA; transition: all 0.3s ease;"
                                        placeholder="{{ __('Email') }}"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        onfocus="this.style.borderColor='#20B2AA'; this.style.boxShadow='0 0 0 2px rgba(32, 178, 170, 0.1)';"
                                        onblur="this.style.borderColor='#E0FFFF'; this.style.boxShadow='none';">
                                </div>
                                @if ($errors->has('email'))
                                    <div style="color: #e74c3c; font-size: 0.875rem; margin-top: 0.5rem; font-family: 'Poppins', sans-serif;">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </div>
                                @endif
                            </div>

                            <!-- Password Input -->
                            <div style="margin-bottom: 1.5rem;">
                                <div style="position: relative;">
                                    <div style="position: absolute; top: 50%; left: 0; transform: translateY(-50%); padding-left: 1rem; z-index: 10; color: #20B2AA;">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                    <input id="password"
                                        style="width: 100%; padding: 0.75rem 1rem 0.75rem 3rem; border: 2px solid #E0FFFF; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 1rem; background: #F8F9FA; transition: all 0.3s ease;"
                                        name="password"
                                        placeholder="{{ __('Password') }}"
                                        type="password"
                                        required
                                        onfocus="this.style.borderColor='#20B2AA'; this.style.boxShadow='0 0 0 2px rgba(32, 178, 170, 0.1)';"
                                        onblur="this.style.borderColor='#E0FFFF'; this.style.boxShadow='none';">
                                </div>
                                @if ($errors->has('password'))
                                    <div style="color: #e74c3c; font-size: 0.875rem; margin-top: 0.5rem; font-family: 'Poppins', sans-serif;">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </div>
                                @endif
                            </div>

                            <!-- Remember Me Checkbox -->
                            <div style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                                <input name="remember"
                                    id="customCheckLogin"
                                    type="checkbox"
                                    {{ old('remember') ? 'checked' : '' }}
                                    style="margin-right: 0.5rem; width: 18px; height: 18px; accent-color: #20B2AA;">
                                <label for="customCheckLogin" style="font-family: 'Poppins', sans-serif; color: #6c757d; font-size: 0.9rem; cursor: pointer;">
                                    {{ __('Remember me') }}
                                </label>
                            </div>

                            <!-- Sign In Button -->
                            <div style="text-align: center; margin-bottom: 1.5rem;">
                                <button type="submit"
                                        style="background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); color: white; border: none; border-radius: 50rem; padding: 1rem 3rem; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; width: 100%; max-width: 200px;"
                                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(32, 178, 170, 0.3)';"
                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                    {{ __('Sign in') }}
                                </button>
                            </div>

                            <!-- Create Account Link -->
                            @if(config('app.isft') || isset($_GET['showCreate']))
                                <div style="text-align: center;">
                                    <hr style="border: none; border-top: 1px solid #E0FFFF; margin: 1.5rem 0;" />
                                    <a href="{{ route('register') }}"
                                    style="background: linear-gradient(135deg, #E0FFFF 0%, #F0FFFF 100%); color: #20B2AA; border: 2px solid #20B2AA; border-radius: 50rem; padding: 0.75rem 2rem; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 0.9rem; text-decoration: none; display: inline-block; transition: all 0.3s ease;"
                                    onmouseover="this.style.background='#20B2AA'; this.style.color='white'; this.style.transform='translateY(-2px)';"
                                    onmouseout="this.style.background='linear-gradient(135deg, #E0FFFF 0%, #F0FFFF 100%)'; this.style.color='#20B2AA'; this.style.transform='translateY(0)';">
                                        {{ __('Create new account') }}
                                    </a>
                                </div>
                            @endif
                        </form>


                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="" style="color: rgb(32, 178, 170);">
                                <small>{{ __('Forgot password?') }}</small>
                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
