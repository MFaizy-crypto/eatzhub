<?php

namespace Modules\Stripelinks\Http\Controllers;

use App\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Stripe\Charge;
use Stripe\Customer;

class Main extends Controller
{
    /**
     * @var Order order - The order
     */
    public $order;

    public function onSiteStripeCheckout($orderid){
        $order=Order::findOrFail($orderid);
        $this->order=$order;

        $total_price = (int) (($order->order_price_with_discount + $order->delivery_price) * 100);
        $chargeOptions = [];

        if(config('settings.stripe_useVendor')){
            config(['settings.stripe_secret' => $this->order->restorant->getConfig('stripe_secret','')]);
            config(['settings.stripe_key' => $this->order->restorant->getConfig('stripe_key','')]);
        } else if (config('settings.enable_stripe_connect') && $this->order->restorant->user->stripe_account) {
            $chargeOptions=$this->stripeConnect();
        }
        \App\Services\ConfChanger::switchCurrency($this->order->restorant);

       

        Stripe::setApiKey(config('settings.stripe_secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
              'price_data' => [
                'currency' => config('settings.cashier_currency'),
                'product_data' => [
                  'name' => __('Order')." #".$order->id_formated,
                ],
                'unit_amount' => $total_price,
              ],
              'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripelinks.success',['ordermd'=>md5($order->id)]),
            'cancel_url' => route('stripelinks.cancel',['ordermd'=>md5($order->id)]),
          ]);

          return redirect($session->url);
    }

    public function success($ordermd){

        //Find the order
        $order=Order::where('md',$ordermd)->first();
        if($order){
            $order->payment_status = 'paid';
            $order->update();
            return redirect()->route('order.success', ['order' => $order]);
        }else{
           abort(404);
        }
         
    }

    public function cancel($ordermd){

        //Find the order
        $order=Order::where('md',$ordermd)->first();
        if($order){
            return redirect()->route('order.cancel', ['order' => $order]);
        }else{
            abort(404);
        }
         
    }

  public function stripeConnect(){
    
    $application_fee_amount = 0;

    // Delivery fee - parte de la comisión de la plataforma
    // $application_fee_amount += (int) ($this->order->delivery_price);
    
    // Static fee (comisión fija de la plataforma)
    $application_fee_amount += (float) $this->order->static_fee;

    // Percentage fee (comisión porcentual de la plataforma)
    // $application_fee_amount += (float) $this->order->fee_value;
    $application_fee_amount += (float) $this->order->tax_fees;

    // Tip (propina) - parte de la comisión de la plataforma
    if (!empty($this->order->tip)) {
        // $application_fee_amount += (int) $this->order->tip;
    }

    // Convertir el total de comisiones a centavos para Stripe
    $application_fee_amount = (int) (float) ($application_fee_amount * 100);

    // Crear el objeto de opciones para Stripe
    $chargeOptions = [
        'application_fee_amount' => $application_fee_amount, // Monto total de la comisión (incluyendo delivery y propina)
        'transfer_data' => [
            'destination' => $this->order->restorant->user->stripe_account, // Cuenta del restaurante
        ],
    ];

    // Total sin comisiones (este monto se transfiere al restaurante)
    $chargeOptions['amount'] = (int) (float) ($this->order->total_amount - $this->order->tax_fees * 100); // Solo el monto del pedido sin delivery ni propina

    return $chargeOptions;
}

}
