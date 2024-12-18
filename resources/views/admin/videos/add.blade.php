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
                        <h3>Create Video</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/videos') }}">Video List</a>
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
            {!!Form::open(array('route'=>'admin.video_store','method'=>'POST', 'enctype'=>'multipart/form-data'))!!}
                <div class="row">
                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="title">
                                Title
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="title" id="title" placeholder="Title"  value="{{ old('title') }}">
                        </fieldset>
                    </div>
                    <div class="col-lg-4">
                        <fieldset class="form-group">
                            <label for="category" class="form-label semibold">
                                Category
                                <span class="color-red">*</span>
                            </label>
                            <select id="category" name="category" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                @foreach($categories as $row)
                                <option value="{{ $row->id }}" @if (old('category') == $row->id) {{ 'selected' }} @endif>{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-lg-4">
                        <fieldset class="form-group">
                            <label for="type" class="form-label semibold">
                                Type
                                <span class="color-red">*</span>
                            </label>
                            <select id="type" name="type" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                @foreach($types as $row)
                                <option value="{{ $row->id }}" @if (old('type') == $row->id) {{ 'selected' }} @endif>{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-lg-4">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="file">
                                Video File
                                <span class="color-red">*</span>
                            </label>
                            <input type="file" class="form-control" name="file" id="file" accept="video/*" placeholder="File">
                        </fieldset>
                    </div>
                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="description">
                                Description
                            </label>
                            <textarea class="form-control" name="description" placeholder="Description" rows="5">{{ old('description') }}</textarea>
                        </fieldset>
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/video/create') }}" class="btn btn-inline btn-secondary pull-left">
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