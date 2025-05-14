<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class UserManualChapter extends Model
{
    use softDeletes;

	protected $table = "user_manual_chapters";

    protected $guarded = ['id'];

}
