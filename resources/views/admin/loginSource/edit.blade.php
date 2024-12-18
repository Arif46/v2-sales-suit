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
                        <h3>Update Source</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ route('admin.loginSources.index') }}">Source List</a>
                            </li>
                            <li class="active">Edit Source</li>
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
            {!!Form::open(array('route'=>['admin.loginSources.update', 'id'=>$loginSource->id],'method'=>'PUT'))!!}
                <div class="row">
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="source">
                                Source URL
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="source" id="source" value="{{$loginSource->source}}" placeholder="Enter URL" required="">
                        </fieldset>
                    </div>
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="host_name">
                                Host Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="host_name" id="host_name" value="{{$loginSource->host_name}}"  placeholder="Host Name" required="">
                        </fieldset>
                    </div>
                </div><!--.row-->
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