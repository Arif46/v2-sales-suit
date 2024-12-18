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
                        <h3>Update Role</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/roles') }}">Roles List</a>
                            </li>
                            <li class="active">Update: {{$role->name}}</li>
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
            {!!Form::model($role,['method'=>'PETCH','url'=>['admin/roles/update',$role->id]])!!}
                <div class="row">
                    <div class="col-lg-1"></div>
                    <div class="col-lg-6">
                        <div class="form-group row">
                            <label class="col-sm-3 form-control-label" style="margin-top: 10px;">
                                Role Name
                                <span class="color-red">*</span>
                            </label>
                            <div class="col-sm-8">
                                <p class="form-control-static">
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Name" required="" value="{{$role->name}}">
                                </p>
                            </div>
                        </div>
                    </div>
                    
                </div><!--.row-->
                @foreach($data as $key=>$row)
                <section class="card card-default mb-3">
                    <header class="card-header border-bottom-0">
                        <div class="checkbox-bird mb-0" style="display: inline-block;">
                            <input type="checkbox" class="parent" id="check-{{$row['parent']->id}}" name="permissions[]" value="{{$row['parent']->id}}" @if(in_array($row['parent']->id,$rolePermissions)){{'checked'}}@endif>
                            <label for="check-{{$row['parent']->id}}">{{$row['parent']->title}}</label>
                        </div>
                        @if(count($row['childs']) > 0)
                        <div class="checkbox pull-right mb-0" onclick="checkAll(this);">
                            <input type="checkbox" id="select-{{$key}}">
                            <label for="select-{{$key}}">Select all</label>
                        </div>
                        @endif
                    </header>
                    @if(count($row['childs']) > 0)
                    <div class="card-block" style="padding: 10px 20px;">
                        <div class="row">
                            @foreach($row['childs'] as $child)
                            <div class="col-lg-4">
                                <div class="checkbox-bird" style="margin: auto;">
                                    <input type="checkbox" id="check-{{$child->id}}" name="permissions[]" value="{{$child->id}}" onclick="checkParent(this);" @if(in_array($child->id,$rolePermissions)){{'checked'}}@endif>
                                    <label for="check-{{$child->id}}">{{$child->title}}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </section>
                @endforeach
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/roles/edit') }}/{{ $role->id }}" class="btn btn-inline btn-secondary pull-left">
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

<script type="text/javascript">
    function checkAll(now){
        var check = $(now).find('input[type = "checkbox"]').prop("checked");
        if(check == true){
            $(now).closest('section').find('input[type = "checkbox"]').attr('checked', 'checked');
        }else{
            $(now).closest('section').find('input[type = "checkbox"]').removeAttr('checked', 'checked');
        }
        
    }

    function checkParent(now){
        var check = $(now).prop("checked");
        if(check == true){ 
            var parent = $(now).closest('section').find('.parent').prop("checked");
            if(parent == false){
                $(now).closest('section').find('.parent').attr('checked', 'checked');
            }
        }
        
    }
</script>
@endsection