<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;


class ApplyuserMarketCountry extends Model
{
    protected $guard_name = 'applyuser_market_countries';

    public function this_user()
    {
        return $this->belongsTo('App\Models\Applyuser','user_id','id');
    }

    public function market_country()
    {
        return $this->belongsTo('App\Models\MarketCountry','market_country_id','id');
    }


}
