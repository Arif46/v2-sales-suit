<?php

namespace App\Http\Controllers\Api\V1\Home;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PostmarkWebhookResponse;

class PostmarkWebhooksController extends Controller{

    public function batch_email(Request $req){

    	$wh=new PostmarkWebhookResponse;

    	$wh->fill(
    		$req->only(
    			'RecordType',
					'ServerID',
					'MessageID',
					'MessageStream',
					'Metadata',
					'Tag'
				)
    	);

    	$wh->RespondedJsonData=json_encode($req->all());
    	$wh->save();

    	return res_msg('Postmark webwook request saved successfully!.');

    }

}
