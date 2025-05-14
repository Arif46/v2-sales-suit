@extends('admin.layouts.admin')

@section('content')

<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Table of Content Entry</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/table_content/list') }}">Table of Content List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

           @if ($message = Session::get('success'))
            <div class="row mb-1">
                <div class="col-md-12">
                    <div class="alert alert-success" style="font-size: small; border-color: #e0f3e1 !important;padding: 10px;">
                    {{@$message}}
                    </div>
                </div>
            </div>
            @endif
            @if ($message = Session::get('error'))
                <div class="row mb-1">
                    <div class="col-md-12">
                        <div class="alert alert-danger" style="font-size: small; border-color: #158a1b !important;padding: 10px;">
                        {{@$message}}
                        </div>
                    </div>
                </div>
            @endif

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
            {!!Form::open(array('route'=>'admin.table_content.table_content_store','method'=>'POST', 'id'=>'manualForm'))!!}
                <div class="row">

                    <div class="col-lg-4">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="name" id="name" value="" placeholder="Name" required>
                        </fieldset>
                    </div>

                    <div class="col-lg-4">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="chapter_id">
                                Chapter
                                <span class="color-red">*</span>
                            </label>
                            <select class="form-control" name="chapter_id" id="chapter_id" required>
                                <option value="0">Parent</option>
                                @foreach($chapters as $chapter)
                                    <option value="{{ $chapter->id }}">{{ $chapter->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    <div class="col-lg-4">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="serial_number">
                                Serial Number
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="serial_number" id="serial_number" placeholder="e.g. 1,2" value="{{ $latestSerial }}" required>
                        </fieldset>
                    </div>
                </div><!--.row-->
                
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/table_content/create') }}" class="btn btn-inline btn-secondary pull-left">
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