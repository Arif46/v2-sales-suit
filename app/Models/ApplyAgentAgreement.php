<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApplyAgentAgreement extends Model
{
    protected $table = "apply_agent_agreement";
    public $timestamps = false;
}