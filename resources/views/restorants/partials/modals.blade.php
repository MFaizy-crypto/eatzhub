<div class="modal fade" id="productModal" z-index="9999" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-" role="document" id="modalDialogItem">
        <div class="modal-content rounded-3">
            <!-- Updated Header with Theme Color -->
            <div class="modal-header rounded-top-3" style="background-color: #20B2AA; border-bottom: 2px solid #008B8B;">
                <h5 id="modalTitle" class="modal-title text-white fw-bold" id="modal-title-new-item"></h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size: 1.5rem;">×</span>
                </button>
            </div>

            <div class="modal-body p-0">
                <div class="card shadow border-0 rounded-bottom-3">
                    <div class="card-body px-lg-5 py-lg-5">
                        <div class="row">
                            <div class="col-sm col-md col-lg text-center" id="modalImgPart">
                                <img id="modalImg" src="" width="295px" height="200px" class="rounded-3">
                            </div>
                            <div class="col-sm col-md col-lg col-lg" id="modalItemDetailsPart">
                                <input id="modalID" type="hidden">
                                <span id="modalPrice" class="new-price fw-bold fs-4" style="color: #20B2AA;"></span>
                                <p id="modalDescription" class="mt-2"></p>

                                <div id="variants-area" class="mt-4">
                                    <label class="form-control-label fw-semibold">{{ __('Select your options') }}</label>
                                    <div id="variants-area-inside" class="mt-2">
                                    </div>
                                </div>

                                <div id="exrtas-area" class="mt-4">
                                    <label class="form-control-label fw-semibold">{{ __('Extras') }}</label>
                                    <div id="exrtas-area-inside" class="mt-2">
                                    </div>
                                </div>

                                <div class="quantity-area mt-4">
                                    <div class="form-group">
                                        <label class="form-control-label fw-semibold" for="quantity">{{ __('Quantity') }}</label>
                                        <input
                                            type="number"
                                            oninput="validateInput(this)"
                                            min="1"
                                            step="1"
                                            onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                            name="quantity"
                                            id="quantity"
                                            class="form-control rounded-pill border-2 text-center mt-2"
                                            style="border-color: #20B2AA !important; max-width: 120px;"
                                            placeholder="1"
                                            value="1"
                                            required
                                            autofocus
                                        >
                                    </div>

                                    <script>
                                        function validateInput(input) {
                                            if (input.value > currentItem.qty) {
                                                if(currentItem.qty==0){
                                                    alert('The item is out of stock');
                                                }else{
                                                    alert('The number must not be greater than '+currentItem.qty);
                                                }
                                                input.value=currentItem.qty;
                                            }
                                        }
                                    </script>

                                    <div class="quantity-btn mt-4">
                                        <div id="addToCart1">
                                            <button class="btn btn-lg rounded-pill px-5 text-white fw-bold border-0"
                                                    style="background-color: #20B2AA;"
                                                    v-on:click='addToCartAct'>
                                                {{ __('Add To Cart') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Inform if closed -->
                                @if (isset($openingTime)&&!empty($openingTime))
                                <div class="mt-3 p-3 rounded-3" style="background-color: #E0FFFF;">
                                    <span class="fw-semibold" style="color: #2C3E50;">{{__('Opens')}} {{ $openingTime }}</span>
                                    @if(!(isset($canDoOrdering)&&!$canDoOrdering))
                                    <br>
                                    <span class="text-muted">{{__('Pre orders are possible')}}</span>
                                    @endif
                                </div>
                                @endif
                                <!-- End inform -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-import-restaurants" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
    <div class="modal-dialog modal- modal-dialog-centered modal-" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modal-title-new-item">{{ __('Import restaurants from CSV') }}</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="card bg-secondary shadow border-0">
                    <div class="card-body px-lg-5 py-lg-5">
                        <div class="col-md-10 offset-md-1">
                        <form role="form" method="post" action="{{ route('import.restaurants') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group text-center{{ $errors->has('item_image') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="resto_excel">Import your file</label>
                                <div class="text-center">
                                    <input type="file" class="form-control form-control-file" name="resto_excel" accept=".csv, .ods, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                                </div>
                            </div>
                            <input name="category_id" id="category_id" type="hidden" required>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary my-4">{{ __('Save') }}</button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@isset($restorant)
<div class="modal fade" id="modal-restaurant-info" tabindex="-1" role="dialog" aria-labelledby="modal-form" aria-hidden="true">
    <div class="modal-dialog modal- modal-dialog-centered modal-lg" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="modalRestaurantTitle"  class="modal-title notranslate">{{ $restorant->name }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="card">
                    <div class="card-header bg-white text-center">
                        <img class="rounded img-center" src="{{ $restorant->icon }}" width="90px" height="90px"></img>
                        <h4 class="heading mt-4">{{ $restorant->name }} &nbsp;@if(count($restorant->ratings))<span><i class="fa fa-star" style="color: #dc3545"></i> <strong>{{ number_format($restorant->averageRating, 1, '.', ',') }} <span class="small">/ 5 ({{ count($restorant->ratings) }})</strong></span></span>@endif</h4>
                        <p class="description">{{ $restorant->description }}</p>
                        @if(!empty($openingTime) && !empty($closingTime))
                            <p class="description">{{ __('Open') }}: {{ $openingTime }} - {{ $closingTime }}</p>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="nav-wrapper">
                            <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="tabs-icons-text" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link mb-sm-3 mb-md-0 active" id="tabs-icons-text-1-tab" data-toggle="tab" href="#tabs-icons-text-1" role="tab" aria-controls="tabs-icons-text-1" aria-selected="true">{{ __('About') }}</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-2-tab" data-toggle="tab" href="#tabs-icons-text-2" role="tab" aria-controls="tabs-icons-text-2" aria-selected="false">{{ __('Reviews') }}</a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="tabs-icons-text-1" role="tabpanel" aria-labelledby="tabs-icons-text-1-tab">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="heading-small">{{ __('Phone') }}</h6>
                                        <p class="heading-small text-muted">{{ $restorant->phone }}</p>
                                        <br/>
                                        <h6 class="heading-small">{{ __('Address') }}</h6>
                                        <p class="heading-small text-muted">{{ $restorant->address }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div id="map3" class="form-control form-control-alternative"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tabs-icons-text-2" role="tabpanel" aria-labelledby="tabs-icons-text-2-tab">
                                @if(count($restorant->ratings) != 0)
                                    <br/>
                                    <h5>{{ count($restorant->ratings) }} {{ count($restorant->ratings) == 1 ? __('Review') : __('Reviews')}}</h5>
                                    <hr />

                                    @foreach($restorant->ratings as $rating)
                                        <div class="strip">
                                            <span class="res_title"><b>{{ $rating->user->name }}</b></span><span class="float-right"><i class="fa fa-star" style="color: #dc3545"></i> <strong>{{ number_format($rating->rating, 1, '.', ',') }} <span class="small">/ 5</strong></span></span><br />
                                            <span class="text-muted"> {{ $rating->created_at->format(env('DATETIME_DISPLAY_FORMAT','d M Y')) }}</span><br/>
                                            <br/>
                                            <span class="res_description text-muted">{{ $rating->comment }}</span><br />
                                        </div>
                                    @endforeach
                                @else
                                  <p>{{ __('There are no reviews yet.') }}<p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endisset


