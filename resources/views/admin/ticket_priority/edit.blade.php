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
                        <h3>Token Priority</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/ticket-priority') }}">Token Priority List</a>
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
            {!!Form::model($editPriority,['method'=>'PETCH','route'=>['admin.priority_update',$editPriority->id]])!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="name" id="name" value="{{ $editPriority->name }}" placeholder="Name" required="" autocomplete="off">
                        </fieldset>
                         <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                               Time In Hours
                                <span class="color-red">*</span>
                            </label> 
                            <input type="text" class="form-control" name="time" id="decimal_limit_check" value="{{ $editPriority->time }}" placeholder="ex: 1.2" autocomplete="off"> 
                        </fieldset>

                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                               Color
                                <span class="color-red">*</span>
                            </label>
                             <input type="color"  id="favcolor" name="color" value="{{ $editPriority->color}}">
                        </fieldset> 
                        
                    </div>
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/ticket-priority/edit') }}/{{ $editPriority->id }}" class="btn btn-inline btn-secondary pull-left">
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
    $(function(){ 
 
 
 $('#decimal_limit_check').keyup(function(){

        var number = $(this).val();
         if(number < 0){
            alert("Time will not be negetive.! pls enter valid time");
         }
        
        if(number.indexOf('.')!=-1){         
           if(number.split(".")[1].length > 1){                
               if( isNaN( parseFloat( this.value ) ) ) return;
               this.value = parseFloat(this.value).toFixed(1);
           }  
        }            
       return this; //for chaining
    }); 
});
</script>
@endpush
@endsection