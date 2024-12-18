<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CronjobLog extends Model{

    protected $table = "cronjob_logs", $guarded=['id'];

}
