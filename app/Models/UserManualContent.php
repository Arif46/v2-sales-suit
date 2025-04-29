<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserManualContent extends Model
{
    use SoftDeletes;

	protected $table = "user_manual_contents";

    protected $guarded = ['id'];

    // has many relationship with UserManualTag
    public function tags()
    {
        return $this->hasMany(UserManualTag::class, 'user_manual_content_id', 'id');
    }

}
