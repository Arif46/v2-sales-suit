<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserManualTag extends Model
{
	protected $table = "user_manual_tags";

    protected $guarded = ['id'];

}
