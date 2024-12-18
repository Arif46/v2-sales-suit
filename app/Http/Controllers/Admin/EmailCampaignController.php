<?php

namespace App\Http\Controllers\Admin;

ini_set('max_execution_time', 0);
ini_set("memory_limit",-1);

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\Admin\SalesAdminCampaignEmail;
use App\Models\BatchEmail;
use File; 
use Excel;
use DB;

class EmailCampaignController extends Controller
{
    public function index()
    {
        $auth_admin=auth_user('admin');

		if(!in_array($auth_admin->type, [1, 5])){
			abort(404);
		}

		$data=[
			'api_token'=>$auth_admin->api_token
		];

		return view('admin.email_campaign.list', $data);
        
        // $campaigns = model('AdminCampaign')::withCount('campaign_emails')->get();
        // return view('admin.email_campaign.list', compact('campaigns'));
    }

    public function sales_sample_email($id){

        $batch_email = model('BatchEmail')::find($id);
        
		$mail=new SalesAdminCampaignEmail($batch_email);

		return $mail->with([
			'to_email'=>'example@gmail.com'
		]);

	}

    public function create()
    {
        return view('admin.email_campaign.add_campaign');
    }

    public function store(Request $request)
    {
        // dd($request->all());

        $this->validate($request, array(
            'campaign_name'      => 'required'
        ));

        $email_campaign = model('AdminCampaign')::create([
            'campaign_name' => $request->campaign_name,
            'email' => $request->email
        ]);


        if ($request->hasFile('email_data')) {
            $this->importFile($email_campaign, $request->email_data);
            return redirect()->back()->with('success','Campaign added successfully');
        }

        return redirect()->back()->with('success','Campaign added successfully');

    }

    public function importFile($email_campaign, $file){ 

        $extension = File::extension($file->getClientOriginalName());
        if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {

            $path = $file->getRealPath();
            $data = Excel::load($path, function($reader) {})->get(); 
            
            if(!empty($data) && $data->count()){
                $emails = [];

                foreach ($data as $key => $value) {

                    if($value->email){
                        $emails[] = [
                            'admin_campaign_id' => $email_campaign->id,
                            'email'             => $value->email
                        ];
                    }
   
                } 

                $insertData = DB::table('admin_campaign_emails')->insert($emails);

                return true;
                
            }

        }else { 
                return redirect()->back()->with('error','File is a '.$extension.' file.!! Please upload a valid xls/csv file..!!');
        }
    }

    
    public function show($id)
    {
        
    }

    
    public function edit($id)
    {
        $hash_id = hash_ids($id, false);
        
        $campaign = model('AdminCampaign')::find($hash_id[0]);
        return view('admin.email_campaign.edit_campaign', compact('campaign'));
    }

    
    public function update(Request $request, $id)
    {
        dd($request->all());
    }

    
    public function destroy($id)
    {
        //
    }
}
