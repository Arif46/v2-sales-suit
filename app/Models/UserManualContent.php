<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserManualContent extends Model
{
    use SoftDeletes;

	protected $table = "user_manual_contents";

    protected $guarded = ['id'];

    public function chapter()
    {
        return $this->belongsTo(UserManualChapter::class, 'manual_chapter_id', 'id');
    }

}
