@extends('admin.modal_pages.base')

@section('main')
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

<style type="text/css">
    .role_add .form-label {
        color: #5d5d5d !important;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px !important;
    }
</style>

<form class="ajax-form" action="{{ url()->current() }}" method="POST">
    {{ csrf_field() }}
    <div class="role_add" style="padding: 10px 15px; margin: 10px 15px 15px; border-radius: 0.25rem; background: #fff;">
        <section class="card card-default mb-3">
            <div class="row" style="padding: 10px 20px;">
                <div class="col-lg-12">
                    <fieldset class="form-group">
                        <label class="form-label semibold" for="role_name">
                            Role Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" name="role_name" id="role_name" placeholder="Name">
                    </fieldset>
                </div>
            </div>
        </section>
        @foreach($permissions as $key=>$row)
        <section class="card card-default mb-3">
            <header class="card-header border-bottom-0">
                <div class="checkbox-bird mb-0" style="display: inline-block;">
                    <input type="checkbox" class="parent" id="check-{{$row->id}}" name="permissions[]" value="{{$row->id}}">
                    <label for="check-{{$row->id}}">
                        @if($row->title)
                        {{ sorten_string($row->title,30) }}
                        @else
                        {{ sorten_string(convert_title_case($row->name),30) }}
                        @endif
                    </label>
                </div>
                @if(count($row->child_crm) > 0)
                <div class="checkbox pull-right mb-0" onclick="checkAll(this);">
                    <input type="checkbox" id="select-{{$key}}">
                    <label for="select-{{$key}}">Select all</label>
                </div>
                @endif
            </header>
            @if(count($row->child_crm) > 0)
            <div class="card-block" style="padding: 10px 20px;">
                <div class="row">
                    @if(count($row->child_crm->where('group_by','Important'))>0)
                    <div class="col-lg-12 mb-1 mt-1">
                        <span style="font-size: 14px;font-weight: 600">Important : </span>
                    </div>
                    @foreach($row->child_crm->where('group_by','Important') as $child)
                    <div class="col-lg-12">
                        <div class="checkbox-bird" style="margin: auto;">
                            <input type="checkbox" id="check-{{$child->id}}" name="permissions[]" value="{{$child->id}}" onclick="checkParent(this);">
                            <label for="check-{{$child->id}}">
                                @if($child->title)
                                {{ sorten_string($child->title,30) }}
                                @else
                                {{ sorten_string(convert_title_case($child->name),30) }}
                                @endif

                                @if($child->comment)
                                <span class="text-danger">({{$child->comment}})</span>
                                @endif
                            </label>
                        </div>
                    </div>
                    @endforeach
                    @endif
                    @if(count($row->child_crm->where('group_by','Permissions'))>0)
                    <div class="col-lg-12 mb-1 mt-1">
                        <span style="font-size: 14px;font-weight: 600">Permissions : </span>
                    </div>
                    @foreach($row->child_crm->where('group_by','Permissions') as $child)
                    <div class="col-lg-4">
                        <div class="checkbox-bird" style="margin: auto;">
                            <input type="checkbox" id="check-{{$child->id}}" name="permissions[]" value="{{$child->id}}" onclick="checkParent(this);">
                            <label for="check-{{$child->id}}">
                                @if($child->title)
                                {{ sorten_string($child->title,30) }}
                                @else
                                {{ sorten_string(convert_title_case($child->name),30) }}
                                @endif
                            </label>
                        </div>
                    </div>
                    @endforeach
                    @endif
                    @if(count($row->child_crm->where('group_by','Features'))>0)
                    <div class="col-lg-12 mb-1 mt-1">
                        <span style="font-size: 14px;font-weight: 600">Features : </span>
                    </div>
                    @foreach($row->child_crm->where('group_by','Features') as $child)
                    <div class="col-lg-4">
                        <div class="checkbox-bird" style="margin: auto;">
                            <input type="checkbox" id="check-{{$child->id}}" name="permissions[]" value="{{$child->id}}" onclick="checkParent(this);">
                            <label for="check-{{$child->id}}">
                                @if($child->title)
                                {{ sorten_string($child->title,30) }}
                                @else
                                {{ sorten_string(convert_title_case($child->name),30) }}
                                @endif
                            </label>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
            @endif
        </section>
        @endforeach
    </div>
  
    <div class="row">
        <div class="col-md-12 px-4 text-right">
            <button class="btn btn-inline cancel_button" data-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-submit submit_button">        
                Submit
            </button>
        </div>
    </div>

</form>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>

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