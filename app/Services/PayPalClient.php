<?php
namespace App\Services;

use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;

class PayPalClient
{
    public static function client()
    {
        $config = config('services.paypal');
        $env = $config['sandbox']
            ? new SandboxEnvironment($config['client_id'], $config['client_secret'])
            : new ProductionEnvironment($config['client_id'], $config['client_secret']);

        return new PayPalHttpClient($env);
    }
}
