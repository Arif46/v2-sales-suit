<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketTag extends Model
{
    protected $table ="ticket_tags";

    protected $fillable =['ticket_id','t_tag_id','created_by','updated_by'];

    public function tags_name(){

    	return $this->belongsTo('App\Models\TkTag','t_tag_id','id');
    }
}
