@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<style type="text/css">
    .scrollable{
        height: 365px;
        overflow-y: auto;
    }
    .scrollable::-webkit-scrollbar {
      width: 5px;
      background: #f2f3f5;
    }

    .scrollable::-webkit-scrollbar-thumb {
      background: #00a8ff;
    }
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Create Package</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/packages') }}">Package List</a>
                            </li>
                            <li class="active">Create New</li>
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
            {!!Form::open(array('route'=>'admin.packages_store','method'=>'POST'))!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Name" required="" value="{{old('name')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="price">
                                Price
                                <span class="color-red">*</span>
                            </label>
                            <input type="number" class="form-control" name="price" id="price" placeholder="price" required="" step="0.01" min="0" value="{{old('price')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="per_user_price">
                                Per User Price
                                <span class="color-red">*</span>
                            </label>
                            <input type="number" class="form-control" name="per_user_price" id="per_user_price" placeholder="User Price" required="" step="0.01" min="0" value="{{old('per_user_price')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="semi_annually_discount">
                                Semi Annually Discount Percentage
                            </label>
                            <input type="number" class="form-control" name="semi_annually_discount" id="semi_annually_discount" placeholder="Semi Annually Discount" step="0.01" min="0" value="{{old('semi_annually_discount')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="annually_discount">
                                Annually Discount Percentage
                            </label>
                            <input type="number" class="form-control" name="annually_discount" id="annually_discount" placeholder="Annually Discount" step="0.01" min="0" value="{{old('annually_discount')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_office">
                                Number of Office
                            </label>
                            <input type="number" class="form-control" name="num_of_office" id="num_of_office" placeholder="Office" min="0" value="{{old('num_of_office')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_user">
                                Number of User
                                <span class="color-red">*</span>
                            </label>
                            <input type="number" class="form-control" name="num_of_user" id="num_of_user" placeholder="User" required="" min="0" value="{{old('num_of_user')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_leads">
                                Number Of Leads
                            </label>
                            <input type="number" class="form-control" name="num_of_leads" id="num_of_leads" placeholder="Leads" min="0" value="{{old('num_of_leads')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_email">
                                Number Of Email
                                <span class="color-red">*</span>
                            </label>
                            <input type="number" class="form-control" name="num_of_email" id="num_of_email" placeholder="Email" required="" min="0" value="{{old('num_of_email')}}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_storage">
                                Storage (In GB)
                                <span class="color-red">*</span>
                            </label>
                            <input type="number" class="form-control" name="num_of_storage" id="num_of_storage" placeholder="Storage" required="" min="0" value="{{old('num_of_storage')}}">
                        </fieldset>
                    </div>
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="short_name">
                                Features
                                <span class="color-red">*</span>
                            </label>
                            <div class="scrollable">
                                @foreach($permissions as $row)
                                <div class="checkbox">
                                    <input type="checkbox" id="permission{{$row->id}}" name="features[]" value="{{$row->id}}">
                                    <label for="permission{{$row->id}}">{{$row->title?$row->title:$row->name}}</label>
                                </div>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                </div><!--.row-->
                <div class="row mt-3">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/packages/create') }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-save"></i>
                            </span>
                            Submit
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection