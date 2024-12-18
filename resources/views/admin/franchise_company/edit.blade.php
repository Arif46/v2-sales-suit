@extends('admin.layouts.admin')

@section('content')
@push('css-head')

@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Franchise Company</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/franchise-companies') }}">List</a>
                            </li>
                            <li class="active">Update</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-no-border alert-txt-colored alert-close alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul>
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                </div>
            @endif
            {!!Form::model($franchise,['method'=>'PETCH','route'=>['admin.franchise_companies_update',$franchise->id]])!!}

                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                              Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="name" id="name" placeholder="Name" value="{{$franchise->name }}" required="">
                        </fieldset> 
                    </div>
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="Email">
                                Email
                            </label>
                            <input type="email" class="form-control form-control-sm" value="{{$franchise->email }}" name="email" id="email" placeholder="Email">
                        </fieldset> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                       <fieldset class="form-group">
                           <label class="form-label semibold" for="country_id">
                                Country
                           </label>
                          <select id="country_id" name="country_id" class="form-control form-control-sm">
                               <option disabled="" selected="" value="">Choose One..</option>
                               @foreach($countries as $row) 
                               <option value="{{ $row->id}}" @if($row->id == $franchise->country_id) selected @endif>{{ $row->name}}</option>
                               @endforeach  
                           </select>
                       </fieldset> 
                   </div>
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="City">
                                City
                            </label>
                            <input type="text" class="form-control form-control-sm" value="{{$franchise->city }}" name="city" id="city" placeholder="City">
                        </fieldset> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="Address">
                                Address
                            </label>
                            <input type="text" class="form-control form-control-sm" value="{{$franchise->address }}" name="address" id="address" placeholder="Address">
                        </fieldset> 
                    </div>
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="Monthly Email Qota">
                                Monthly Email Quota
                            </label>
                            <input type="number" class="form-control form-control-sm" value="{{$franchise->monthly_email_quota }}" name="monthly_email_quota" id="monthly_email_quota" placeholder="Monthly Email Quota">
                        </fieldset> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 text-right">
                        <a href="{{ url('admin/franchise-companies/edit') }}/{{ $franchise->id }}" class="btn btn-sm btn-secondary">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-sm btn-success">
                            <span class="btn-icon"> 
                                <i class="fa fa-edit"></i>
                            </span>
                            Update
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->

<script type="text/javascript"> 
    $(function(){  

         
   }); 
</script>

@endsection