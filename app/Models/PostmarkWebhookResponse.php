<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostmarkWebhookResponse extends Model{

	protected $fillable=[
		'RecordType',
		'ServerID',
		'MessageID',
		'MessageStream',
		'Metadata',
		'Tag'
	];

}
