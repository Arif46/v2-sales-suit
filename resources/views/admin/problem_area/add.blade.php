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
                        <h3>Create Problem Area</h3>
                        <ol class="breadcrumb breadcrumb-simple">Problem Area
                            <li>
                                <a href="{{ url('admin/problem-area') }}">Problem Area List</a>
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
            {!!Form::open(array('route'=>'admin.problem_area_store','method'=>'POST'))!!}

                <div class="row">
                 <div class="col-lg-6">
                    <fieldset class="form-group">
                        <label class="form-label semibold" for="module_id">
                          Module
                            <span class="color-red">*</span>
                        </label>
                        <select name="module" class="form-control" id="module_id">
                            <option value="crm">CRM</option> 
                            <option value="applyuser">Applyuser</option>  
                            <option value="franchise">Franchise</option>  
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
                            <input type="text" class="form-control" name="area" id="area" placeholder="Name" required="">
                        </fieldset> 
                    </div>
                </div>
                <div class="row">
                     <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="parent_id">
                               Choose Parent
                                <span class="color-red"></span>
                            </label>
                           <select id="parent_id" name="parent_id" class="form-control">
                                <option selected="" disabled="">Choose Parent..</option> 
                                @foreach($parents as $row)
                                <option value="{{$row->id}}">
                                    {{ $row->area }} 
                                </option>
                                @endforeach
                            </select>
                        </fieldset> 
                    </div>
                </div><!--.row--> 
               
                <div class="row">
                     <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="serial">
                               Serial
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="serial" id="serial" placeholder="ex:1,2" required="">
                        </fieldset> 
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        {{-- <a href="{{ url('admin/problem-area/create') }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a> --}}
                        <button type="submit" class="btn btn-inline btn-success pull-left">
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

