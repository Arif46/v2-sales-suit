<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketDepartment extends Model
{
    protected $table ="ticket_departments";

    protected $fillable =['department','status'];
}
