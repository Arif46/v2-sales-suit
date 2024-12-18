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
                        <h3>Update Document</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/documents') }}">Document List</a>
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
            {!!Form::model($document,['method'=>'PETCH','route'=>['admin.admin_documents_update',$document->id]])!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label for="country_id" class="form-label semibold">
                                Choose Country
                                <span class="color-red">*</span>
                            </label>
                            <select id="country_id" name="country_id" class="form-control" required="">
                                <option selected="" disabled="">Choose one..</option>
                                @foreach($countries as $row)
                                <option value="{{$row->id}}" @if($row->id == $document->country_id){{'selected'}}@endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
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
                                <option value="{{$row->id}}" @if($row->id == $document->level_id){{'selected'}}@endif>{{$row->name}}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-lg-6">
                        <fieldset class="form-group doc">
                            <label class="form-label semibold">
                                Document list
                                <span class="color-red">*</span>
                            </label>
                            <ul class="document_list">
                                @foreach(json_decode($document->document_list,true) as $row)
                                <li class="box">
                                   <span class="remove"><i class="fa fa-times"></i></span>
                                   <input type="text" class="form-control first" name="document_list[]" value="{{ $row['title'] }}" placeholder="Document title" required="">
                                   <input type="text" class="form-control" name="short_code[]" value="{{ $row['code'] }}" placeholder="Short Code" required="">
                                </li>
                                @endforeach
                                <span id="add_more_place"></span>
                                <li>
                                   <span class="btn btn-inline btn-block btn-sm btn-success-outline add_more">
                                       Add more
                                   </span> 
                                </li>
                            </ul>
                        </fieldset>
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/documents/edit') }}/{{ $document->id }}" class="btn btn-inline btn-secondary pull-left">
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
@push('scripts')
    <script type="text/javascript">
        $('.add_more').on('click',function(e){
            e.preventDefault();
            $('#add_more_place').append(''
                +'<li class="box">'
                +'<span class="remove"><i class="fa fa-times"></i></span>'
                +'<input type="text" class="form-control first" name="document_list[]" placeholder="Document title" required="">'
                +'<input type="text" class="form-control" name="short_code[]" placeholder="Short Code" required="">'
                +'</li>'  
            );
        });
        $('.document_list').on('click','.remove',function(e){
            e.preventDefault();
            $(this).closest('li').remove();
        });
    </script>
@endpush
@endsection