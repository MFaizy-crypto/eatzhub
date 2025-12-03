<div id="cartSideNav" class="sidenav-cart sidenav-cart-close notranslate">
    <div class="offcanvas-menu-inner">
        <!-- Updated Header with Curved Bottom -->
        <div class="minicart-heading p-4 rounded-bottom-4" style="background-color: #20B2AA; border-bottom: 2px solid #008B8B;">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="text-white fw-bold mb-0">{{ __('Shopping Cart') }}</h4>
                <a href="javascript:void(0)" class="closebtn text-white fs-2 fw-bold" onclick="closeNav()" style="text-decoration: none;">&times;</a>
            </div>
        </div>

        <div class="minicart-content">
            <div class="searchable-container p-3">
                <div id="cartList">
                    <div v-for="item in items" class="items col-xs-12 col-sm-12 col-md-12 col-lg-12 clearfix mb-3">
                        <div class="info-block block-info clearfix p-3 rounded-4" style="background-color: #E0FFFF; border: 1px solid #20B2AA;">
                            <div class="square-box pull-left">
                                <img :src="item.attributes.image" class="productImage rounded-3" width="80" height="85" alt="" style="border: 2px solid #20B2AA;">
                            </div>
                            <div class="ml-3" style="margin-left: 95px;">
                                <h6 class="product-item_title fw-bold mb-1" style="color: #2C3E50;">@{{ item.name }}</h6>
                                <p class="product-item_quantity mb-2 fw-semibold" style="color: #20B2AA;">@{{ item.quantity }} x @{{ item.attributes.friendly_price }}</p>
                                <div class="row g-2">
                                    <button type="button" v-on:click="decQuantity(item.id)" :value="item.id" class="btn btn-sm page-link col-auto rounded-pill border-0" style="background-color: #20B2AA; color: white;">
                                        <span class="btn-inner--icon"><i class="fa fa-minus"></i></span>
                                    </button>
                                    <button type="button" v-on:click="incQuantity(item.id)" :value="item.id" class="btn btn-sm page-link col-auto rounded-pill border-0" style="background-color: #20B2AA; color: white;">
                                        <span class="btn-inner--icon"><i class="fa fa-plus"></i></span>
                                    </button>
                                    <button type="button" v-on:click="remove(item.id)" :value="item.id" class="btn btn-sm page-link col-auto rounded-pill border-0" style="background-color: #dc3545; color: white;">
                                        <span class="btn-inner--icon"><i class="fa fa-trash"></i></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="totalPrices" v-cloak>
                    <div class="card card-stats mb-4 mb-xl-0 border-0 rounded-4" style="background-color: #E0FFFF;">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col text-center">
                                    <span v-if="itemsCount==0" class="text-muted fw-semibold">{{ __('Cart is empty') }}!</span>
                                    <div v-if="itemsCount">
                                        <span class="fw-bold fs-5" style="color: #2C3E50;">{{ __('Subtotal') }}:</span>
                                        <span class="ammount fw-bold fs-5 ms-2" style="color: #20B2AA;">@{{ totalPriceFormat }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br/>

                    <div v-if="itemsCount" v-cloak class="text-center">
                        <a href="/cart-checkout" class="btn btn-lg w-100 rounded-pill border-0 fw-bold text-white py-3" style="background-color: #20B2AA;">
                            {{ __('Checkout') }}
                        </a>
                    </div>

                    <br/>

                    <div v-if="itemsCount" v-cloak class="text-center mobile-menu">
                        <a type="button" class="btn btn-lg w-100 rounded-pill border-2 fw-bold py-3"
                           style="background-color: white; color: #20B2AA; border-color: #20B2AA !important;"
                           onclick="closeNav()">
                            {{ __('Continue Shopping') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Additional curved border styles */
    .rounded-bottom-4 {
        border-bottom-left-radius: 1rem !important;
        border-bottom-right-radius: 1rem !important;
    }

    .rounded-4 {
        border-radius: 1rem !important;
    }

    .rounded-3 {
        border-radius: 0.75rem !important;
    }

    .rounded-pill {
        border-radius: 50rem !important;
    }

    /* Smooth transitions */
    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(32, 178, 170, 0.3);
    }

    .info-block {
        transition: all 0.3s ease;
    }

    .info-block:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(32, 178, 170, 0.2);
    }
</style>
