<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller{

	public function index($name, $id){

		if($name=='media'){

			$media=\App\Models\Media::find($id);

			if($media){

				$exists=Storage::disk('media')->exists($media->file);

				if($exists){
					return Storage::disk('media')->download($media->file);
				}else{
					return response(['msg'=>'Download file not exists!.'], 404);
				}

			}else{

				return response(['msg'=>'Download file not exists!.'], 404);

			}

		}else{

			return response(['msg'=>'Download type name not specified!.'], 404);

		}

		

	}

}
