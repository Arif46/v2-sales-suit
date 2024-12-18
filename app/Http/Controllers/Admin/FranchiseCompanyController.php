<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\FranchiseCompany;
use App\Models\Applyuser;
use Auth;

class FranchiseCompanyController extends Controller
{
     
    public function index()
    {
      $franchise_companies = model('FranchiseCompany')::with('country_name')->where('status',1)->orderBy('id','DESC')->paginate(50);  

      return view('admin.franchise_company.list', compact('franchise_companies'));
    }

    
    public function create()
    {
        $countries = model('Country')::where('status',1)->orderBy('name','ASC')->select('id','name')->get();
        return view('admin.franchise_company.add', compact('countries'));
    }

     
    public function store(Request $request)
    { 
        $admin_data = Auth::guard('admin')->user();
        
        $this->validate(request(), [
            'name' => 'required',
            // 'country_id' => 'required',
            
        ]);
        // dd($request->all());
        
        $franchise = new FranchiseCompany();
        $franchise->name = $request->name;
        $franchise->country_id = $request->country_id; 
        $franchise->address = $request->address; 
        $franchise->email = $request->email; 
        $franchise->city = $request->city;
        $franchise->monthly_email_quota = $request->monthly_email_quota; 
        $franchise->status= 1; 

        $franchise->save(); 
        
       return redirect()->action('Admin\FranchiseCompanyController@index')->with('success','Successfully Added!');
    }

    
    public function show($id)
    {
        //
    }

     
    public function edit($id)
    {
        $admin_data = Auth::guard('admin')->user();
        $franchise = FranchiseCompany::find($id);

        $countries = model('Country')::where('status',1)->orderBy('name','ASC')->select('id','name')->get();
        
        return view('admin.franchise_company.edit',compact('franchise','countries'));
    }

    
    public function update(Request $request, $id)
    {
        $this->validate(request(), [
            'name' => 'required',
            // 'country_id' => 'required',
             
        ]);
        // dd($request->all());

        $admin = Auth::guard('admin')->user();
        $franchise = model('FranchiseCompany')::find($id);
        $franchise->name = $request->name;
        $franchise->country_id = $request->country_id;
        $franchise->address = $request->address; 
        $franchise->email = $request->email; 
        $franchise->city = $request->city;
        $franchise->monthly_email_quota = $request->monthly_email_quota; 
        $franchise->update(); 

        return redirect()->action('Admin\FranchiseCompanyController@index')->with('success','Successfully Updated!');
    }

    
    public function destroy($id)
    {
        $admin = Auth::guard('admin')->user();
        $franchise = FranchiseCompany::find($id); 

        FranchiseCompany::whereId($id)->delete();
        return redirect()->action('Admin\FranchiseCompanyController@index')->with('success','Successfully Deleted!');
    }


    public function statusUpdate($id){

        $franchise = FranchiseCompany::find($id);

        if($franchise->status == 0){
            $franchise->status = 1;
            $status = 'published';
        }else{
            $franchise->status = 0;
            $status = 'unpublished';
        }

        $franchise->update();

    }




    public function franchise_user_list(){

        $admin = Auth::guard('admin')->user();

        $franchise_user = Applyuser::where('status',1)->orderBy('name','ASC')->paginate(50); 

        return view('admin.franchise_user.list', compact('franchise_user'));
    } 

    public function create_franchise_user(){

        $admin = Auth::guard('admin')->user();

        $franchise_company = FranchiseCompany::where('status',1)->orderBy('name','ASC')->get(); 

        return view('admin.franchise_user.add', compact('franchise_company'));
    }


    public function store_franchise_user(Request $request){

        $admin = Auth::guard('admin')->user();

        $this->validate($request,[
            'given_name' => 'required',
            'family_name' => 'required',
            'email' => 'required|email|max:255|unique:applyusers',
            'password' => 'required|min:6|confirmed'
        ]);

        $franchise_user = new Applyuser();
        $franchise_user->name = $request->given_name.' '.$request->family_name;
        $franchise_user->email = $request->email;
        $franchise_user->designation = $request->designation; 
        $franchise_user->type = 3;

        $franchise_user->password = bcrypt($request->password);
        $franchise_user->company_id = $request->company_id;
 
        if($request->photo instanceof \Illuminate\Http\UploadedFile){
            $media=upload_aws_media($request->photo,[ 
                 'model' =>get_class($franchise_user),
                 'model_id'=>$franchise_user->id
                ]);
            $franchise_user->photo=$media->id;
        } 
        $franchise_user->save();


        return redirect()->action('Admin\FranchiseCompanyController@franchise_user_list')->with('success','Successfully Created!');
    }


    public function edit_franchise_user($id)
    {
        $admin_data = Auth::guard('admin')->user();
        $franchise_user = Applyuser::find($id);

        $franchise_company = FranchiseCompany::where('status',1)->orderBy('name','ASC')->get();
        
        return view('admin.franchise_user.edit',compact('franchise_user','franchise_company'));
    }

    
    public function update_franchise_user(Request $request, $id)
    {
         $this->validate($request,[
            'name' => 'required',
            'email' => 'required|email|max:255'
        ]);

        $data=Applyuser::find($id);
        $data['name']=$request->name;
        $data['email']=$request->email;
        $data['designation']=$request->designation;
        $data['company_id']=$request->company_id; 

        if($request->photo){  
            if($data->photo){
                delete_aws_media($data->photo); 
            } 
            $media=upload_aws_media($request->photo,[ 
                 'model' =>get_class($data),
                 'model_id'=>$data->id
                ]);
            $data->photo=$media->id;
        }  

        $data->update();

        return redirect()->action('Admin\FranchiseCompanyController@franchise_user_list')->with('success','Successfully Updated!');
    }


    public function franchise_user_delete($id)
    {
        $admin = Auth::guard('admin')->user();
        $franchise = Applyuser::find($id); 

        Applyuser::whereId($id)->delete();
        return redirect()->action('Admin\FranchiseCompanyController@franchise_user_list')->with('success','Successfully Deleted!');
    }


    public function company_wise_franchise_user($id){
        $admin = Auth::guard('admin')->user();

        $franchise_company = model('FranchiseCompany')::find($id);
        $company_wise_franchise_user =model('Applyuser')::where('company_id', $id)->paginate(50);

        return view('admin.franchise_company.company_wise_franchise_user_list',compact('company_wise_franchise_user','franchise_company'));


    }
}
