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
                        <h3>Problem Area Level</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/problem-area') }}">Problem Area List</a>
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
            {!!Form::model($editProblemArea,['method'=>'PETCH','route'=>['admin.problem_area_update',$editProblemArea->id]])!!}

                 <div class="row">
                 <div class="col-lg-6">
                    <fieldset class="form-group">
                        <label class="form-label semibold" for="serial">
                          Module
                            <span class="color-red">*</span>
                        </label>
                       <select id="module_id" name="module" class="form-control">
                            <option value="crm" @if($editProblemArea->module =="crm") {{'selected'}} @endif>CRM</option> 
                            <option value="applyuser" @if($editProblemArea->module =="applyuser") {{'selected'}} @endif>Applyuser</option>  
                            <option value="franchise" @if($editProblemArea->module =="franchise") {{'selected'}} @endif>Franchise</option>  
                        </select>
                    </fieldset> 
                </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="area">
                               Problem Area
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="area" value="{{ $editProblemArea->area }}" id="area" placeholder="Name" required="">
                        </fieldset> 
                    </div>
                </div>

                @if($editProblemArea->parent_id !=0)
                <div class="row">
                     <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="serial">
                               Choose Parent
                                <span class="color-red"></span>
                            </label>
                           <select id="parent_id" name="parent_id" class="form-control">
                                <option selected="" disabled="">Choose Parent..</option> 
                                @foreach($parents as $row)
                                <option value="{{$row->id}}" @if($row->id ==$editProblemArea->parent_id) selected @endif>
                                    {{ $row->area }} 
                                </option>
                                @endforeach
                            </select>
                        </fieldset> 
                    </div>
                </div><!--.row-->
                @endif
                <div class="row">
                     <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="serial">
                               Serial
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="serial" value="{{$editProblemArea->serial }}"id="serial" placeholder="ex:1,2" required="">
                        </fieldset> 
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/problem-area/edit') }}/{{ $editProblemArea->id }}" class="btn btn-inline btn-secondary pull-left">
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
    $(function(){  

        $('#module_id').change(function(){  

            var self=$(this); 
            var id = $(this).val(); 
            var url="{{ route('admin.module-wise-parent-problem-area')}}";   

            if(id){  
            
            $.get(url, {module_id:id}).done(function(res){  

                $("#parent_id").empty();
                  
                  $("#parent_id").append('<option value="">Select One..</option>');
                  res.data.problem_area.forEach(function(row){
                     $("#parent_id").append('<option value="'+row.id+'">'+row.area+'</option>');
                  }) 
                }) 
                
            }else{
                $("#parent_id").empty(); 
            }   
       }); 
   }); 
</script>

@endsection