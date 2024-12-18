<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Package;
use App\Models\Company;
use App\Models\CouponCompany;
use App\Models\CouponPackage;
use App\Models\CrudOperation;
use Auth;
use Session;

class CouponController extends Controller{

    public function __construct(){

        $this->middleware('admin');

    }

    public function index(){

        $coupons = Coupon::orderBy('id','desc')->get();
        return view('admin.coupons.list',compact('coupons'));

    }

    public function create(){
        $companies = Company::where('status', 1)->get();
        $packages = Package::where('status', 1)->get();

        $months =[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24];

        return view('admin.coupons.add', compact('companies','packages','months'));
    }

    public function store(Request $request){

        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'code' => 'required|unique:coupons',
            'date' => 'required',
            'amount' => 'required',
            'type' => 'required',
            'packages' => 'required'
        ]);

        $coupon = new Coupon;
        $coupon->code = $request->code;
        $coupon->added_months = $request->added_months;
        $coupon->allowed_users = $request->allowed_users;
        $coupon->gross_amount = $request->gross_amount;
        $coupon->num_of_user = $request->num_of_user;
        $coupon->num_of_email = $request->num_of_email;
        $coupon->num_of_storage = $request->num_of_storage;
        $coupon->expire = date("Y-m-d",strtotime($request->date));
        if($request->discount == '%'){
            $coupon->percent = 1;
        }
        $coupon->amount = $request->amount;
        if($request->max_uses > 0){
            $coupon->max_uses = $request->max_uses;
        }
        if($request->type == 0){    
            $coupon->is_global = 0;
        }
        $coupon->added_by = $admin->id;
        $coupon->save();

        if($request->type == 0){
            foreach ($request->companies as $key => $value) {
                $cc = new CouponCompany;
                $cc->coupon_id = $coupon->id;
                $cc->company_id = $value;
                $cc->save();
            }
        }

        foreach ($request->packages as $key => $value) {
            $cp = new CouponPackage;
            $cp->coupon_id = $coupon->id;
            $cp->package_id = $value;
            $cp->save();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'coupons';
        $operation->action_type = 'insert';
        $operation->module_id = $coupon->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CouponController@index')->with('success','Successfully Created!');
    }

    public function show($id){

        $coupon = Coupon::with(['added_by_data','status_by_data','updated_by_data'])->find($id);
        return view('admin.coupons.view',compact('coupon'));

    }

    public function edit($id){

        $coupon = Coupon::find($id);
        $companies = Company::where('status', 1)->get();
        $packages = Package::where('status', 1)->get();
        $months =[1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24];
        return view('admin.coupons.edit',compact('coupon','companies','packages','months'));

    }

    public function update(Request $request, $id){

        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'code' => 'required',
            'date' => 'required',
            'amount' => 'required',
            'type' => 'required',
            'packages' => 'required'
        ]);

        $coupon = Coupon::find($id);
        $coupon->code = $request->code;
        $coupon->added_months = $request->added_months;
        $coupon->allowed_users = $request->allowed_users;
        $coupon->gross_amount = $request->gross_amount;
        $coupon->num_of_user = $request->num_of_user;
        $coupon->num_of_email = $request->num_of_email;
        $coupon->num_of_storage = $request->num_of_storage;
        $coupon->expire = date("Y-m-d",strtotime($request->date));
        if($request->discount == '%'){
            $coupon->percent = 1;
        }else{
            $coupon->percent = null;
        }
        $coupon->amount = $request->amount;
        if($request->max_uses > 0){
            $coupon->max_uses = $request->max_uses;
        }else{
            $coupon->max_uses = null;
        }
        if($request->type == 0){    
            $coupon->is_global = 0;
        }else{
            $coupon->is_global = 1;
        }
        $coupon->updated_by = $admin->id;
        $coupon->update();

        if($request->type == 0){
            $couponCompany = CouponCompany::where('coupon_id', $id)->delete();
            foreach ($request->companies as $key => $value) {
                $cc = new CouponCompany;
                $cc->coupon_id = $coupon->id;
                $cc->company_id = $value;
                $cc->save();
            }
        }

        $couponPackage = CouponPackage::where('coupon_id', $id)->delete();
        foreach ($request->packages as $key => $value) {
            $cp = new CouponPackage;
            $cp->coupon_id = $coupon->id;
            $cp->package_id = $value;
            $cp->save();
        }

        $operation = new CrudOperation;
        $operation->module_type = 'coupons';
        $operation->action_type = 'update';
        $operation->module_id = $coupon->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        return redirect()->action('Admin\CouponController@index')->with('success','Successfully Updated!');

    }

    public function destroy($id){

        $couponCompany = CouponCompany::where('coupon_id', $id)->delete();
        $couponPackage = CouponPackage::where('coupon_id', $id)->delete();
        $coupon = Coupon::find($id);
        $admin = Auth::guard('admin')->user();

        $operation = new CrudOperation;
        $operation->module_type = 'coupons';
        $operation->action_type = 'delete';
        $operation->module_id = $coupon->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();

        Coupon::whereId($id)->delete();
        return redirect()->action('Admin\CouponController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id){
        $admin = Auth::guard('admin')->user();
        $coupon = Coupon::find($id);
        $coupon->status_by = $admin->id;

        if($coupon->status == 0){
            $coupon->status = 1;
            $status = 'published';
        }else{
            $coupon->status = 0;
            $status = 'unpublished';
        }
        $coupon->update();

        $operation = new CrudOperation;
        $operation->module_type = 'coupons';
        $operation->action_type = $status;
        $operation->module_id = $coupon->id;
        $operation->login_record = Session::get('login_record');
        $operation->save();
        
    }
}
