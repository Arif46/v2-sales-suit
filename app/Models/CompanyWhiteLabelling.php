<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\Relation;


class CompanyWhiteLabelling extends Model{

    protected $table = "company_white_labelling";
    public $timestamps = false;
    // use SoftDeletes;
    // protected $table = 'crm';
    // protected $guarded=['id'];
    //CompanyWhiteLabelling
}
