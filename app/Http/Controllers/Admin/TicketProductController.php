<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TicketProduct;
use Auth;

class TicketProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    
    public function index()
    {
         $productList = TicketProduct::where('status',1)->orderBy('name','ASC')->get(); 
         return view('admin.products.list',compact('productList'));
    }

    
    public function create()
    {
        return view('admin.products.add');
    }

   
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $this->validate($request,[
            'name' => 'required'
        ]);

        $input = $request->all(); 

         try {
            TicketProduct::create($input);
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            return redirect('admin/products')->with('success', 'Ticket Product Inserted Successfully.');
        }elseif ($bug == 1062) {
            return redirect('admin/products')->with('error', 'Ticket Product is Found Duplicate');
        }
        else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }

   
    public function show($id)
    {
        
    }

    
    public function edit($id)
    {
        $editProduct = TicketProduct::FindOrFail($id);
        return view ('admin.products.edit', compact('editProduct'));
    }

    
    public function update(Request $request, $id)
    {
         $agent = Auth::guard('admin')->user();
         $dataUpdate = TicketProduct::FindOrFail($id);

        try {
            $dataUpdate->update($request->all());
            $bug = 0;
        } catch (\Exception $e) {
            $bug = $e->errorInfo[1];
        }
        if ($bug == 0) {
            return redirect('admin/products')->with('success', 'Product Update Successfully.');
        }elseif ($bug == 1062) {
            return redirect('admin/products')->with('error', 'Product is Found Duplicate');
        }
        else {
            return redirect()->back()->with('error', 'Something Error Found !, Please try again.');
        }
    }

   
    public function destroy($id)
    {
         $agent = Auth::guard('admin')->user();
         $deleteData = TicketProduct::FindOrFail($id);  
         $deleteData->delete();

         return redirect()->action('Admin\TicketProductController@index')->with('success','Successfully Deleted!');
    }

    public function statusUpdate($id)
    {
        $admin = Auth::guard('admin')->user();
        $products = TicketProduct::find($id); 

        if($products->status == 0){
            $products->status = 1;
            $status = 'published';
        }else{
            $products->status = 0;
            $status = 'unpublished';
        }
        $products->update();

        
    }
}
