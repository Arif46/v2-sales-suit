<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FranchiseController extends Controller{ 

	public function child_problem_areas(Request $request){

		$child_problem_areas = model('ProblemArea')::where('parent_id',$request->problem_area_id)->orderBy('serial')->select('id','area')->get();

		return [
			'msg'=>'Child problem areas data',
			'data'=>[
				'child_problem_areas'=>$child_problem_areas
			]
		];

	}

}
