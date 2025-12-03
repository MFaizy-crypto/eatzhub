@extends('layouts.front', ['class' => ''])

@section('extrameta')
<title>{{ $restorant->name }}</title>
<!--<meta property="og:image" itemprop="image" content="{{ $restorant->logom }}">-->
<!--<meta property="og:image:type" content="image/png">-->
<!--<meta property="og:image:width" content="590">-->
<!--<meta property="og:image:height" content="400">-->
<!--<link rel="stylesheet" href="{{ asset('argonfront/img/favicon.png') }}" type="image/png">-->
<meta name="og:title" property="og:title" content="{{ $restorant->name }}">
<meta name="description" content="{{ $restorant->description }}">
<link rel="icon" type="image/png" href="{{ asset('argonfront/img/favicon.png') }}">
    <!--<link rel="stylesheet" href="{{ asset('argonfront/img/favicon.png') }}" type="image/png">-->
@if (\Akaunting\Module\Facade::has('googleanalytics'))
    @include('googleanalytics::index')
@endif
@endsection

 <style>
        /* Base styles for all tabs */
        .nav-pills .nav-link {
            border-radius: 25px !important;
            padding: 8px 20px !important;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #20B2AA;
        }

        /* Inactive tabs */
        .nav-pills .nav-link:not(.active) {
            background-color: #E0FFFF !important;
            color: #2C3E50 !important;
        }

        /* Active tabs */
        .nav-pills .nav-link.active {
            background-color: #20B2AA !important;
            color: white !important;
            border: none !important;
            font-weight: 600;
        }
    </style>


<style>
    .restaurant-card {
        transition: all 0.4s ease;
        border: 1px solid rgba(32, 178, 170, 0.2);
    }

    .restaurant-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }

    .card-img-top {
        border-top-left-radius: 16px !important;
        border-top-right-radius: 16px !important;
    }
</style>

@section('addiitional_button_3')
    @include('restorants.partials.itemsearch')
    @if (\Akaunting\Module\Facade::has('cards')&&$restorant->getConfig('enable_loyalty', false))

        <li class="web-menu mr-1">
            <a href="{{ route('loyalty.landing',['alias'=>$restorant->subdomain])}}" class="btn btn-neutral btn-icon btn-cart" style="cursor:pointer;">
                <span class="btn-inner--icon">
                    <i class="fa fa-id-card-o"></i>
                </span>
                <span class="nav-link-inner--text">{{ __('loyalty.loyalty_program') }}</span>
            </a>
        </li>
        <li class="mobile-menu">
            <a href="{{ route('loyalty.landing',['alias'=>$restorant->subdomain])}}" class="nav-link" >
                <span class="btn-inner--icon">
                  <i class="fa fa-id-card-o"></i>
                </span>
                <span class="nav-link-inner--text">{{  __('loyalty.loyalty_program') }}</span>
            </a>
        </li>
    @endif
@endsection



@section('content')
<?php
    function clean($string) {
        $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.

        return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
     }
?>

@include('restorants.partials.modals')

    <section class="section-profile-cover section-shaped grayscale-05 d-none d-md-none d-lg-block d-lx-block">
      <!-- Circles background -->
      <img class="bg-image" loading="lazy" src="{{ $restorant->coverm }}" style="width: 100%;">
      <!-- SVG separator -->
      <div class="separator separator-bottom separator-skew">
        <svg x="0" y="0" viewBox="0 0 2560 100" preserveAspectRatio="none" version="1.1" xmlns="http://www.w3.org/2000/svg">
          <polygon class="fill-white" points="2560 0 2560 100 0 100"></polygon>
        </svg>
      </div>
    </section>

    <section class="section pt-lg-0 mb--5 mt--9 d-none d-md-none d-lg-block d-lx-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title white"  <?php if($restorant->description){echo 'style="border-bottom: 1px solid #f2f2f2;"';} ?> >
                        <h1 class="display-3 text-white notranslate" data-toggle="modal" data-target="#modal-restaurant-info" style="cursor: pointer;">{{ $restorant->name }}</h1>

                        <p class="display-4" style="margin-top: 120px">{{ $restorant->description }}</p>
                        @include('restorants.partials.social_links')

                        <p><i class="ni ni-watch-time"></i> @if(!empty($openingTime))<span class="closed_time">{{__('Opens')}} {{ $openingTime }}</span>@endif @if(!empty($closingTime))<span class="opened_time">{{__('Opened until')}} {{ $closingTime }}</span> @endif |   @if(!empty($restorant->address))<i class="ni ni-pin-3"></i></i> <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($restorant->address) }}"><span class="notranslate">{{ $restorant->address }}</span></a>  | @endif @if(!empty($restorant->phone)) <i class="ni ni-mobile-button"></i> <a href="tel:{{$restorant->phone}}">{{ $restorant->phone }} </a> @endif</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    @include('partials.flash')
                </div>
                @if (auth()->user()&&auth()->user()->hasRole('admin'))
                    @include('restorants.admininfo')
                @endif
            </div>
        </div>

    </section>
    <section class="section section-lg d-md-block d-lg-none d-lx-none" style="padding-bottom: 0px">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @include('partials.flash')
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="title">
                        <h1 class="display-3 text notranslate" data-toggle="modal" data-target="#modal-restaurant-info" style="cursor: pointer;">{{ $restorant->name }}</h1>
                        <p class="display-4 text">{{ $restorant->description }}</p>
                        @include('restorants.partials.social_links')
                        <p><i class="ni ni-watch-time"></i> @if(!empty($openingTime))<span class="closed_time">{{__('Opens')}} {{ $openingTime }}</span>@endif @if(!empty($closingTime))<span class="opened_time">{{__('Opened until')}} {{ $closingTime }}</span> @endif   @if(!empty($restorant->address))<i class="ni ni-pin-3"></i></i> <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($restorant->address) }}">{{ $restorant->address }}</a>  | @endif @if(!empty($restorant->phone)) <i class="ni ni-mobile-button"></i> <a href="tel:{{$restorant->phone}}">{{ $restorant->phone }} </a> @endif</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section pt-lg-0" id="restaurant-content" style="padding-top: 0px">
        <input type="hidden" id="rid" value="{{ $restorant->id }}"/>
        <div class="container container-restorant">



           @if(!$restorant->categories->isEmpty())
            <nav class="tabbable sticky" style="top: {{ config('app.isqrsaas') ? 64:88 }}px;">
                <ul class="nav nav-pills bg-white mb-2" id="categoriesNav">
                    <li class="nav-item nav-item-category">
                        <a class="nav-link mb-sm-3 mb-md-0 all-categories-tab active"
                        data-toggle="tab"
                        role="tab"
                        href=""
                        data-tab-type="all">
                            {{ __('All categories') }}
                        </a>
                    </li>
                    @foreach ($restorant->categories as $key => $category)
                        @if(!$category->aitems->isEmpty())
                            <li class="nav-item nav-item-category" id="{{ 'cat_'.clean(str_replace(' ', '', strtolower($category->name)).strval($key)) }}">
                                <a class="nav-link mb-sm-3 mb-md-0 category-tab"
                                data-toggle="tab"
                                role="tab"
                                id="{{ 'nav_'.clean(str_replace(' ', '', strtolower($category->name)).strval($key)) }}"
                                href="#{{ clean(str_replace(' ', '', strtolower($category->name)).strval($key)) }}"
                                data-tab-type="category">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </nav>
        @endif




            @if(!$restorant->categories->isEmpty())
            @foreach ( $restorant->categories as $key => $category)
                @if(!$category->aitems->isEmpty())
                <div id="{{ clean(str_replace(' ', '', strtolower($category->name)).strval($key)) }}" class="{{ clean(str_replace(' ', '', strtolower($category->name)).strval($key)) }}">
                    <h1>{{ $category->name }}</h1><br />
                </div>
                @endif
                <div class="row {{ clean(str_replace(' ', '', strtolower($category->name)).strval($key)) }}">
                    @foreach ($category->aitems as $item)
                        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
                            <div class="card restaurant-card h-100 border-0 shadow rounded-4" style="background-color: #E0FFFF;">
                                <!-- Card Image Section -->
                                @if(!empty($item->image))
                                <div class="card-img-top position-relative" style="height: 220px; overflow: hidden;">
                                    <figure class="m-0" style="height: 100%;">
                                        <a @if (!($item->qty_management==1&&$item->qty<1)) onClick="setCurrentItem({{ $item->id }})" @endif href="javascript:void(0)" style="display: block; height: 100%;">
                                            <img src="{{ $item->logom }}"
                                                loading="lazy"
                                                data-src="{{ config('global.restorant_details_image') }}"
                                                class="img-fluid lazy w-100 h-100"
                                                style="object-fit: cover;"
                                                alt="{{ $item->name }}">
                                        </a>
                                    </figure>
                                    <!-- Out of Stock Badge -->
                                    @if ($item->qty_management==1&&$item->qty<1)
                                        <div class="position-absolute top-0 start-0 m-3 bg-danger text-white rounded-pill px-3 py-1 small">
                                            {{ __('Out of stock')}}
                                        </div>
                                    @endif
                                </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <!-- Item Name -->
                                    @if ($item->qty_management==1&&$item->qty<1)
                                        <div class="text-muted mb-2">
                                            [{{ __('Out of stock')}}] - {{ $item->name }}
                                        </div>
                                    @else
                                        <div class="fw-bold text-uppercase small mb-2" style="color: #20B2AA;">
                                            {{ $category->name ?? __('Item') }}
                                        </div>
                                        <h5 class="card-title mb-2">
                                            <a class="text-decoration-none text-dark" onClick="setCurrentItem({{ $item->id }})" href="javascript:void(0)">
                                                <b>{{ $item->name }}</b>
                                            </a>
                                        </h5>
                                    @endif

                                    <!-- Description -->
                                    <div class="res_description text-muted mb-3 flex-grow-1">
                                        {{ $item->short_description }}
                                    </div>

                                    <!-- Price and Allergens -->
                                    <div class="row mt-auto">
                                        <div class="col-6">
                                            <div class="res_mimimum">
                                                @if ($item->discounted_price>0)
                                                    <span class="text-muted" style="text-decoration: line-through; font-size: 0.9rem;">
                                                        @money($item->discounted_price, config('settings.cashier_currency'),config('settings.do_convertion'))
                                                    </span>
                                                    <br>
                                                @endif
                                                <span class="fw-bold" style="color: #20B2AA; font-size: 1.1rem;">
                                                    @money($item->price, config('settings.cashier_currency'),config('settings.do_convertion'))
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="allergens" style="text-align: right;">
                                                @foreach ($item->allergens as $allergen)
                                                    <div class='allergen d-inline-block' data-toggle="tooltip" data-placement="bottom" title="{{$allergen->title}}">
                                                        <img src="{{$allergen->image_link}}" class="img-fluid" style="max-width: 24px; margin-left: 4px;" />
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            @endforeach
            @else
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                        <p class="text-muted mb-0">{{ __('Hmmm... Nothing found!')}}</p>
                        <br/><br/><br/>
                        <div class="text-center" style="opacity: 0.2;">
                            <img src="https://www.jing.fm/clipimg/full/256-2560623_juice-clipart-pizza-box-pizza-box.png" width="200" height="200"></img>
                        </div>
                    </div>
                </div>
            @endif
            <!-- Check if is installed -->
            @if (isset($doWeHaveImpressumApp)&&$doWeHaveImpressumApp)

                <!-- Check if there is value -->
                @if (strlen($restorant->getConfig('impressum_value',''))>5)
                    <h3>{{  __(htmlspecialchars($restorant->getConfig('impressum_title',''))) }}</h3>
                    <?php echo __(htmlspecialchars($restorant->getConfig('impressum_value',''))); ?>
                @endif
            @endif



        </div>

        @if(  !(isset($canDoOrdering)&&!$canDoOrdering)   )
            <div onClick="openNav()" class="callOutShoppingButtonBottom icon icon-shape bg-gradient-red text-white rounded-circle shadow mb-4">
                <i class="ni ni-cart"></i>
            </div>
        @endif

    </section>
    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
        <div class="modal-dialog modal- modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="card bg-secondary shadow border-0">
                        <div class="card-header bg-transparent pb-2">
                            <h4 class="text-center mt-2 mb-3">{{ __('Call Waiter') }}</h4>
                        </div>
                        <div class="card-body px-lg-5 py-lg-5">
                            <form role="form" method="post" action="{{ route('call.waiter') }}">
                                @csrf
                                @if (!isset($_GET['tid']))
                                    @include('partials.fields',$fields)
                                @else
                                    <input type="hidden" value="{{$_GET['tid']}}" name="table_id"  id="table_id"/>
                                @endif


                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary my-4">{{ __('Call Now') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@if (isset($showGoogleTranslate)&&$showGoogleTranslate&&!$showLanguagesSelector)
    @include('googletranslate::buttons')
@endif
@if ($showLanguagesSelector)
    @section('addiitional_button_1')
        <div class="dropdown web-menu">
            <a href="#" class="btn btn-neutral dropdown-toggle " data-toggle="dropdown" id="navbarDropdownMenuLink2">
                <!--<img src="{{ asset('images') }}/icons/flags/{{ strtoupper(config('app.locale'))}}.png" /> --> {{ $currentLanguage }}
            </a>
            <ul class="dropdown-menu" aria-labelledby="">
                @foreach ($restorant->localmenus()->get() as $language)
                    @if ($language->language!=config('app.locale'))
                        <li>
                            <a class="dropdown-item" href="?lang={{ $language->language }}">
                                <!-- <img src="{{ asset('images') }}/icons/flags/{{ strtoupper($language->language)}}.png" /> --> {{$language->languageName}}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endsection
    @section('addiitional_button_1_mobile')
        <div class="dropdown mobile_menu">

            <a type="button" class="nav-link  dropdown-toggle" data-toggle="dropdown"id="navbarDropdownMenuLink2">
                <span class="btn-inner--icon">
                  <i class="fa fa-globe"></i>
                </span>
                <span class="nav-link-inner--text">{{ $currentLanguage }}</span>
              </a>
            <ul class="dropdown-menu" aria-labelledby="">
                @foreach ($restorant->localmenus()->get() as $language)
                    @if ($language->language!=config('app.locale'))
                        <li>
                            <a class="dropdown-item" href="?lang={{ $language->language }}">
                               <!-- <img src="{{ asset('images') }}/icons/flags/{{ strtoupper($language->language)}}.png" /> --> {{$language->languageName}}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endsection
@endif

@section('js')
    <script>
        var CASHIER_CURRENCY = "<?php echo  config('settings.cashier_currency') ?>";
        var LOCALE="<?php echo  App::getLocale() ?>";
        var IS_POS=false;
        var TEMPLATE_USED="<?php echo config('settings.front_end_template','defaulttemplate') ?>";
    </script>
    <script src="{{ asset('custom') }}/js/order.js"></script>
    @include('restorants.phporderinterface')
    @if (isset($showGoogleTranslate)&&$showGoogleTranslate&&!$showLanguagesSelector)
        @include('googletranslate::scripts')
    @endif
@endsection

@if (isset($showGoogleTranslate)&&$showGoogleTranslate&&!$showLanguagesSelector)
    @section('head')
        <!-- Style  Google Translate -->
        <link type="text/css" href="{{ asset('custom') }}/css/gt.css" rel="stylesheet">
    @endsection
@endif
