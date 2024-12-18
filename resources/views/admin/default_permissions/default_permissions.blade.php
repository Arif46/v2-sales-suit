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
                        <h3>Default Permissions Assign To Role</h3>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">

            <div class="row">
                <div class="col-md-6">
                    <fieldset class="form-group">
                        <label class="form-label semibold" for="role_id">
                            Select Role
                        </label>
                        <select class="form-control" name="role_id" id="role_id">
                            <option disabled="" selected="" value="">Choose One..</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </fieldset>
                </div>
            </div>

        </div><!--.box-typical-->

        <div class="box-typical box-typical-padding default_permissions_div">
        </div><!--.box-typical-->

    </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection

@push('scripts')
<script>
$(function(){

    $('.default_permissions_div').hide();

    $('#role_id').on('change', function(){

        $('.default_permissions_div').hide();

        var role_id=$(this).val();

        if(role_id){

            $('.default_permissions_div').load("{{ route('admin.modal-get', ['name'=>'default_permissions']) }}?role_id="+role_id, function(){
                $('.default_permissions_div').show();
            });

        };

    });

});
</script>
@endpush