@extends('layouts.front', ['title' => __('User Profile')])
@if (strlen(config('settings.recaptcha_site_key'))>2)
    @section('head')
    {!! htmlScriptTagJsApi([]) !!}
    @endsection
@endif

@section('content')
    <style>
    @media (max-width: 991px) {
        .hero-title { font-size: 2.5rem !important; }
        .section-title { font-size: 2rem !important; }
        input { font-size: 1rem !important; }
    }
    @media (max-width: 768px) {
        .hero-title { font-size: 2rem !important; }
        .section-title { font-size: 1.8rem !important; }
        input { font-size: 0.9rem !important; }
    }
</style>
    @include('users.partials.header', [
        'title' => "",
        'headerImage' =>config('global.restorant_details_cover_image')
    ])


    <div class="container-fluid mt--7">
        <div class="row">

            </div>
            <div class="col-lg-8 col-12 mx-auto">
    <div style="background: white; border-radius: 1rem; box-shadow: 0 10px 30px rgba(32, 178, 170, 0.1); overflow: hidden;">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); padding: 2rem; text-align: center;">
            <h3 class="hero-title" style="font-family: 'Poppins', sans-serif; font-weight: 700; color: white; margin: 0; font-size: 1.75rem;">
                {{ __('Register your restaurant') }}
            </h3>
        </div>

        <!-- Form Body -->
        <div style="padding: 2.5rem;">
            <form id="{{ getFormId() }}" method="post" action="{{ route('newrestaurant.store') }}" autocomplete="off">
                @csrf

                <!-- Success Alert -->
                @if (session('status'))
                    <div style="background: #d4edda; color: #155724; padding: 0.75rem 1.25rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border: 1px solid #c3e6cb; font-family: 'Poppins', sans-serif;">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Restaurant Information Section -->
                <div style="margin-bottom: 2rem;">
                    <h4 class="section-title" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #20B2AA; margin-bottom: 1rem; font-size: 1.25rem;">
                        {{ __('Restaurant information') }}
                    </h4>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; font-family: 'Poppins', sans-serif; font-weight: 600; color: #2C3E50; margin-bottom: 0.5rem;">
                            {{ __('Restaurant Name') }}
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #E0FFFF; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 1rem; background: #F8F9FA; transition: all 0.3s ease;"
                               placeholder="{{ __('Restaurant Name here') }} ..."
                               value="{{ isset($_GET["name"])?$_GET['name']:""}}"
                               required
                               autofocus
                               onfocus="this.style.borderColor='#20B2AA'; this.style.boxShadow='0 0 0 2px rgba(32, 178, 170, 0.1)';"
                               onblur="this.style.borderColor='#E0FFFF'; this.style.boxShadow='none';">
                        @if ($errors->has('name'))
                            <div style="color: #e74c3c; font-size: 0.875rem; margin-top: 0.5rem; font-family: 'Poppins', sans-serif;">
                                <strong>{{ $errors->first('name') }}</strong>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Separator -->
                <hr style="border: none; border-top: 2px solid #E0FFFF; margin: 2rem 0;" />

                <!-- Owner Information Section -->
                <div style="margin-bottom: 2rem;">
                    <h4 class="section-title" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #20B2AA; margin-bottom: 1rem; font-size: 1.25rem;">
                        {{ __('Owner information') }}
                    </h4>

                    <!-- Owner Name -->
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; font-family: 'Poppins', sans-serif; font-weight: 600; color: #2C3E50; margin-bottom: 0.5rem;">
                            {{ __('Owner Name') }}
                        </label>
                        <input type="text"
                               name="name_owner"
                               id="name_owner"
                               style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #E0FFFF; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 1rem; background: #F8F9FA; transition: all 0.3s ease;"
                               placeholder="{{ __('Owner Name here') }} ..."
                               value="{{ isset($_GET["name"])?$_GET['name']:""}}"
                               required
                               onfocus="this.style.borderColor='#20B2AA'; this.style.boxShadow='0 0 0 2px rgba(32, 178, 170, 0.1)';"
                               onblur="this.style.borderColor='#E0FFFF'; this.style.boxShadow='none';">
                        @if ($errors->has('name_owner'))
                            <div style="color: #e74c3c; font-size: 0.875rem; margin-top: 0.5rem; font-family: 'Poppins', sans-serif;">
                                <strong>{{ $errors->first('name_owner') }}</strong>
                            </div>
                        @endif
                    </div>

                    <!-- Owner Email -->
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; font-family: 'Poppins', sans-serif; font-weight: 600; color: #2C3E50; margin-bottom: 0.5rem;">
                            {{ __('Owner Email') }}
                        </label>
                        <input type="email"
                               name="email_owner"
                               id="email_owner"
                               style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #E0FFFF; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 1rem; background: #F8F9FA; transition: all 0.3s ease;"
                               placeholder="{{ __('Owner Email here') }} ..."
                               value="{{ isset($_GET["email"])?$_GET['email']:""}}"
                               required
                               onfocus="this.style.borderColor='#20B2AA'; this.style.boxShadow='0 0 0 2px rgba(32, 178, 170, 0.1)';"
                               onblur="this.style.borderColor='#E0FFFF'; this.style.boxShadow='none';">
                        @if ($errors->has('email_owner'))
                            <div style="color: #e74c3c; font-size: 0.875rem; margin-top: 0.5rem; font-family: 'Poppins', sans-serif;">
                                <strong>{{ $errors->first('email_owner') }}</strong>
                            </div>
                        @endif
                    </div>

                    <!-- Owner Phone -->
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; font-family: 'Poppins', sans-serif; font-weight: 600; color: #2C3E50; margin-bottom: 0.5rem;">
                            {{ __('Owner Phone') }}
                        </label>
                        <input type="text"
                               name="phone_owner"
                               id="phone_owner"
                               style="width: 100%; padding: 0.75rem 1rem; border: 2px solid #E0FFFF; border-radius: 12px; font-family: 'Poppins', sans-serif; font-size: 1rem; background: #F8F9FA; transition: all 0.3s ease;"
                               placeholder="{{ __('Owner Phone here') }} ..."
                               value="{{ isset($_GET["phone"])?$_GET['phone']:""}}"
                               required
                               onfocus="this.style.borderColor='#20B2AA'; this.style.boxShadow='0 0 0 2px rgba(32, 178, 170, 0.1)';"
                               onblur="this.style.borderColor='#E0FFFF'; this.style.boxShadow='none';">
                        @if ($errors->has('phone_owner'))
                            <div style="color: #e74c3c; font-size: 0.875rem; margin-top: 0.5rem; font-family: 'Poppins', sans-serif;">
                                <strong>{{ $errors->first('phone_owner') }}</strong>
                            </div>
                        @endif
                    </div>

                    <!-- Terms and Conditions -->
                    <div style="display: flex; align-items: center; margin-bottom: 2rem;">
                        <input type="checkbox"
                               id="pp"
                               value="pp_checkbox"
                               required
                               style="margin-right: 0.75rem; width: 18px; height: 18px; accent-color: #20B2AA;">
                        <label style="font-family: 'Poppins', sans-serif; color: #2C3E50; font-size: 0.9rem; cursor: pointer;">
                            <a href="/pages/1" target="_blank" style="color: #20B2AA; text-decoration: none; font-weight: 600;">
                                Terms and conditions
                            </a>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div style="text-align: center;">
                    @if (strlen(config('settings.recaptcha_site_key'))>2)
                        @if ($errors->has('g-recaptcha-response'))
                            <div style="color: #e74c3c; font-size: 0.875rem; margin-bottom: 1rem; font-family: 'Poppins', sans-serif;">
                                <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                            </div>
                        @endif
                        {!! htmlFormButton(__('Save'), [
                            'id' => 'thesubmitbtn',
                            'style' => 'background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); color: white; border: none; border-radius: 50rem; padding: 1rem 3rem; font-family: \"Poppins\", sans-serif; font-weight: 600; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; min-width: 150px;'
                        ]) !!}
                    @else
                        <button type="submit"
                                id="thesubmitbtn"
                                style="background: linear-gradient(135deg, #20B2AA 0%, #008B8B 100%); color: white; border: none; border-radius: 50rem; padding: 1rem 3rem; font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; min-width: 150px;"
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(32, 178, 170, 0.3)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                            {{__('Save')}}
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    input:focus {
        outline: none;
    }

    input[type="checkbox"] {
        cursor: pointer;
    }

    a:hover {
        text-decoration: underline !important;
    }
</style>
        </div>
        <br/>
    </div>
@endsection

@section('js')
@if (isset($_GET['name'])&&$errors->isEmpty())
<script>
    "use strict";
    document.getElementById("thesubmitbtn").click();
</script>
@endif
@endsection
