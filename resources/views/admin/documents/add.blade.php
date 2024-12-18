@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Create Document</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/documents') }}">Document List</a>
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
            {!!Form::open(array('route'=>'admin.admin_documents_store','method'=>'POST'))!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label for="country_id" class="form-label semibold">
                                Choose Destination Country
                                <span class="color-red">*</span>
                            </label>
                            <select id="country_id" name="country_id" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                @foreach($countries as $row)
                                <option value="{{$row->id}}">{{$row->name}} ({{$row->iso_3166_3}})</option>
                                @endforeach
                            </select>
                        </fieldset>
                        <fieldset class="form-group">
                            <label for="level_id" class="form-label semibold">
                                Choose Level
                                <span class="color-red">*</span>
                            </label>
                            <select id="level_id" name="level_id" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                @foreach($levels as $row)
                                <option value="{{$row->id}}">{{$row->name}}</option>
                                @endforeach
                            </select>
                        </fieldset>
                        <fieldset class="form-group">
                            <span class="btn btn-inline btn-info pull-right get_input">
                                Get Input Form
                                <span class="btn-icon"> 
                                    <i class="fa fa-hand-o-right"></i>
                                </span>
                            </span>
                        </fieldset>
                    </div>
                    <div class="col-lg-6">
                        <div id="list_input"></div>
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/documents/create') }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right submit hidden">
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
@push('scripts')
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script type="text/javascript">
        $('.get_input').on('click',function(){
            var country = $('#country_id').val();
            var level = $('#level_id').val();
            if(country != null && level != null){
                $('.submit').removeClass('hidden');
                $('.submit').show('slow',function(){
                    $('#list_input').load('list/'+country+'/'+level);
                });
            }else if(country == null && level == null){
                notify('alert','Choose Destination Country & Level. Then try again. ');
            }else if(country == null){
                notify('alert','Choose Destination Country and try again. ');
            }else if(level == null){
                notify('alert','Choose Level and try again. ');
            }
        });
    </script>
@endpush
@endsection