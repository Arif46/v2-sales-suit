<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;


class NotificationSettingValue extends Model
{
    protected $table = 'notification_setting_values';

    public function setting_details(){
        return $this->belongsTo('App\Models\NotificationSetting','setting_id','id');
    }
}
