<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ResourcePlaceholder;

class ResourceController extends Controller{

	public function dynamic_resource(Request $request, $name){

		$resource='\App\Models\\'.\Illuminate\Support\Str::replace(['_', '-'], '', ucwords($name, '_-'));

		if($request->get('query')){

			$resource=$resource::where(json_decode($request->get('query'), true));

		}

		if($request->field && $request->value){

			$resource=$resource::where($request->field, $request->value);

		}

		if(is_string($resource) && $request->get('with')){

			$resource=$resource::with($request->get('with'));

		}elseif($request->get('with')){

			$resource=$resource->with($request->get('with'));

		}

		if(is_string($resource) && $request->get('where_in')){

			$resource=$resource::whereIn($request->get('field'), $request->get('where_in'));

		}elseif($request->get('where_in')){

			$resource=$resource->WhereIn($request->get('field'), $request->get('where_in'));

		}

		if(is_string($resource) && $request->get('where_has')){

			$where_has=json_decode($request->get('where_has'), true);

			$resource=$resource::whereHas($where_has['relation'], function($query)use($where_has){
				$query->where($where_has['query']);
			});

		}elseif($request->get('where_has')){

			$where_has=json_decode($request->get('where_has'));

			$resource=$resource->whereHas($where_has['relation'], function($query)use($where_has){
				$query->where($where_has['query']);
			});

		}

		if(is_string($resource)) return ResourcePlaceholder::collection($resource::all());
		return ResourcePlaceholder::collection($resource->get());

	}

}
