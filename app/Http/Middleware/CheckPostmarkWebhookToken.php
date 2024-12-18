<?php

namespace App\Http\Middleware;

use Closure;

class CheckPostmarkWebhookToken{

    public function handle($req, Closure $next){

        //pm_wh_token=Postmark Webhook Token

        $token="nWAZThjqXydaF4gptuFKS2VyBNzmQK3Oyf6wFe9NCEMs97XfDM5xcZbuEcfvW9vm";
        $pm_wh_token=$req->header('Pm-Wh-Token');

        if($token==$pm_wh_token) return $next($req);
        else return res_msg('Invalid credential.', 401);

    }

}
