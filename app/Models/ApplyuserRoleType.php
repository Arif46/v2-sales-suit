<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;


class ApplyuserRoleType extends Model
{
    protected $guard_name = 'applyuser_market_countries';

    public function this_user()
    {
        return $this->belongsTo('App\Models\Applyuser','user_id','id');
    }

    public function this_market_country()
    {
        return $this->belongsTo('App\Models\MarketCountry','market_country_id','id');
    }

	public function user_type_name($value)
    {
        $data = array(
            '1' => 'SAMS User',
            '3' => 'Country Office'
        );
        return $data[$value];
    }


}
