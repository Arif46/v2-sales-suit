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
                        <h3>Update University List</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/local-universities') }}">University List</a>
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
            {!!Form::model($universitylist,['method'=>'PETCH','route'=>['admin.local_universities_update',$universitylist->id]])!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                University Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="name" id="name" value="{{ $universitylist->name }}" placeholder="Name" required="">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="location">
                                Location
                            </label>
                            <input type="text" class="form-control" name="location" value="{{ $universitylist->location }}" id="short_name" placeholder="Short Name">
                        </fieldset>
                        <fieldset class="form-group">
                            <label for="nationality_id" class="form-label semibold">
                                Choose Country
                                <span class="color-red">*</span>
                            </label>
                            <select id="nationality_id" name="nationality_id" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                @foreach($nationalities as $row)
                                    <option value="{{$row->id}}" @if($row->id == $universitylist->nationality_id){{'selected'}}@endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('aadmin/local-universities/edit') }}/{{ $universitylist->id }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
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
@endsection