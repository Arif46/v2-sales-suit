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
                        <h3>Edit Payment Purpose</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ route('admin.payment-purpose.index') }}">Payment Purpose List</a>
                            </li>
                            <li class="active">Edit Payment Purpose</li>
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
            {!!Form::open(array('route'=>['admin.payment-purpose.update', 'payment_purpose'=>$payment_purpose->id],'method'=>'PUT','enctype'=>'multipart/form-data'))!!}
                <div class="row">
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                Payment Name
                                <span class="color-red">*</span>
                            </label>
                            <input class="form-control" type="text" name="name" required="" value="{{$payment_purpose->name}}">
    
                        </fieldset>
                    </div>
                </div><!--.row-->


                     <div class="row">
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="short_name">
                                Short Name
                                <span class="color-red">*</span>
                            </label>
                            <input class="form-control" type="text" name="short_name" required="" value="{{$payment_purpose->short_name}}">
    
                        </fieldset>
                    </div>
                </div><!--.row-->

                 <div class="row">
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="short_name">
                               Logo
                                <span class="color-red"></span>
                            </label>
                             <input type="file" class="form-control" name="logo" id="file" accept="image/*" placeholder="File">
                        </fieldset>
                    </div> 
                </div>


                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url()->current() }}" class="btn btn-inline btn-secondary pull-left">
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