<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageAddon extends Model{

	protected $guarded=['id'];

	public function package(){

		return $this->belongsTo('App\Models\Package', 'package_id');

	}

}
