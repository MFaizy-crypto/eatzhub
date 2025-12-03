<div class="card card-profile shadow mt--300">
    <div class="px-4">
      <div class="mt-5">
        <h3>{{ __('Items') }}<span class="font-weight-light"></span></h3>
      </div>
        <!-- List of items -->
        <div  id="cartList" class="border-top">
            <br />
            <div  v-for="item in items" class="items col-xs-12 col-sm-12 col-md-12 col-lg-12 clearfix">
                <div class="info-block block-info clearfix" v-cloak>
                    <div class="square-box pull-left">
                    <figure>
                        <img :src="item.attributes.image" :data-src="item.attributes.image"  class="productImage" width="100" height="105" alt="">
                    </figure>
                    </div>
                    <h6 class="product-item_title">@{{ item.name }}</h6>
                    <p class="product-item_quantity">@{{ item.quantity }} x @{{ item.attributes.friendly_price }}</p>
                    <div class="row g-2">
                        <div class="col-auto">
                            <button type="button" v-on:click="decQuantity(item.id)" :value="item.id" class="btn btn-icon btn-sm page-link btn-cart-radius" 
                                    style="background-color: #20B2AA; color: white; border: none; width: 45px;">
                                <span class="btn-inner--icon btn-cart-icon"><i class="fa fa-minus"></i></span>
                            </button>
                        </div>
                        <div class="col-auto">
                            <button type="button" v-on:click="incQuantity(item.id)" :value="item.id" class="btn btn-icon btn-sm page-link btn-cart-radius" 
                                    style="background-color: #20B2AA; color: white; border: none; width: 45px;">
                                <span class="btn-inner--icon btn-cart-icon"><i class="fa fa-plus"></i></span>
                            </button>
                        </div>
                        <div class="col-auto">
                            <button type="button" v-on:click="remove(item.id)"  :value="item.id" class="btn btn-icon btn-sm page-link btn-cart-radius" 
                                    style="background-color: #dc3545; color: white; border: none; width: 45px;">
                                <span class="btn-inner--icon btn-cart-icon"><i class="fa fa-trash"></i></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End List of items -->
    </div>
</div>
<br />

<style>
    .btn-cart-radius {
        border-radius: 8px !important;
        transition: all 0.3s ease;
    }
    
    .btn-cart-radius:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    .btn[style*="background-color: #20B2AA"]:hover {
        background-color: #008B8B !important;
    }
    
    .btn[style*="background-color: #dc3545"]:hover {
        background-color: #c82333 !important;
    }
</style>