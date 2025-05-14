<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserManualNote extends Model
{
    use SoftDeletes;

	protected $table = "user_manual_notes";

    protected $guarded = ['id'];
}
