<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminCampaign extends Model
{
    protected $guarded = [];

    public function campaign_emails()
    {
        return $this->hasMany(AdminCampaignEmail::class, 'admin_campaign_id');
    }
}
