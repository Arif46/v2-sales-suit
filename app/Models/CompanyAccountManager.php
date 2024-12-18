<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyAccountManager extends Model
{
    protected $table = "company_account_managers";

    public function admin_data(){
        return $this->belongsTo('App\Models\Admin', 'admin_id');
    }
}
