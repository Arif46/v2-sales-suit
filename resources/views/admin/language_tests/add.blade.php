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
                        <h3>Create Language Test</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/language_tests') }}">Language Test List</a>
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
            {!!Form::open(array('route'=>'admin.admin_language_tests_store','method'=>'POST'))!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label for="type" class="form-label semibold">
                                Choose Type
                                <span class="color-red">*</span>
                            </label>
                            <select id="type" name="type" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                <option value="1">English</option>
                                <option value="2">Others</option>
                            </select>
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="name" id="name" placeholder="Name" required="">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="short_name">
                                Short Name
                            </label>
                            <input type="text" class="form-control" name="short_name" id="short_name" placeholder="Short Name">
                        </fieldset>
                        <fieldset class="form-group">
                            <label for="parent" class="form-label semibold">
                                Choose Parent
                                <span class="color-red">*</span>
                            </label>
                            <select id="parent" name="parent" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                <option value="0">Parent</option>
                                @foreach($tests as $row)
                                <option value="{{$row->id}}">
                                    {{ $row->name }} {{ $row->short_name?'('.$row->short_name.')':'' }}
                                </option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/language_tests/create') }}" class="btn btn-inline btn-secondary pull-left">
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