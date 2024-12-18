<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyPackage extends Model{

    protected $table = "company_packages";
    protected $guarded=['id'];


    public function package(){
		return $this->belongsTo('App\Models\Package', 'package_id');
	}

}
