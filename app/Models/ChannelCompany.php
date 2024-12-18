<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChannelCompany extends Model
{
    protected $table = "channel_company";

    public function channel_name(){
        return $this->belongsTo('App\Models\Channel','channel_id');
    }

}
