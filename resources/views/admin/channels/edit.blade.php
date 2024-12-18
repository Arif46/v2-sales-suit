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
                        <h3>Update Channel</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/channels') }}">Channels List</a>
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
            {!!Form::model($channel,['method'=>'PETCH', 'enctype'=>'multipart/form-data', 'route'=>['admin.channels_update',$channel->id]])!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="name" value="{{$channel->name}}" id="name" placeholder="Name" required="">
                        </fieldset>

                        <fieldset class="form-group">
                            <label class="form-label" for="logo">
                                Select Icon
                            </label>
                            <div class="row">
                                <div class="col-lg-6">
                                    <img src="{{ asset('/uploads/chanel_images/logo') }}/{{$channel->logo}}" class="img-responsive" height="50">
                                </div>
                                <div class="col-lg-6">
                                    <input type="file" name="logo" id="logo" accept="image/*">
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/channels/edit') }}/{{ $channel->id }}" class="btn btn-inline btn-secondary pull-left">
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