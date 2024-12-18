@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<link rel="stylesheet" href="{{ asset('assets/custom/datepicker/jquery-ui.css') }}">
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Update Coupon</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/coupons') }}">Coupon List</a>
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
            {!!Form::model($coupon,['method'=>'PETCH','route'=>['admin.coupons_update',$coupon->id]])!!}
                <div class="row">
                    <div class="col-lg-3"></div>
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="code">
                                Code
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="code" id="code" value="{{$coupon->code}}" placeholder="Code" required="">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="date">
                                Expire Date
                                <span class="color-red">*</span>
                            </label>
                            <input type="date" class="form-control date" name="date" id="date" value="{{$coupon->expire}}" placeholder="Date" required="">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="added_months">
                                Month
                            </label>
                            <select id="added_months" name="added_months" class="form-control select2">
                                <option disabled="" selected="" value="">Choose one....</option>
                                @foreach($months as $row)
                                <option value="{{$row}}" @if($coupon->added_months==$row){{'selected'}}@endif>{{$row}}</option>
                                @endforeach
                            </select>
                        </fieldset>
                         <fieldset class="form-group">
                            <label class="form-label semibold" for="allowed_users">
                               Allowed Users
                                <span class="color-red"></span>
                            </label>
                            <input type="number" class="form-control" name="allowed_users" id="allowed_users" placeholder="0" value="{{ $coupon->allowed_users }}">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_user">
                                Discount
                                <span class="color-red">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control" min="0" step="0.01" name="amount" value="{{$coupon->amount}}" placeholder="Amount" style="width: 70%;">
                                <select class="form-control" name="discount">
                                    <option selected="" value="%" @if($coupon->percent == 1) selected @endif>Percent</option>
                                    <option value="$" @if($coupon->percent == null) selected @endif>Amount</option>
                                </select>
                            </div>
                        </fieldset>

                        <fieldset class="form-group">
                            <label class="form-label semibold" for="gross_amount">
                               Gross Amount
                            </label>
                            <input type="number" class="form-control" name="gross_amount" id="gross_amount" placeholder="0" step="0.01" min="0" value="{{ $coupon->gross_amount }}">
                        </fieldset>

                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_user">
                               Number of User
                            </label>
                            <input type="number" class="form-control" name="num_of_user" id="num_of_user" placeholder="0" min="0" value="{{ $coupon->num_of_user }}">
                        </fieldset>

                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_email">
                               Number of Email
                            </label>
                            <input type="number" class="form-control" name="num_of_email" id="num_of_email" placeholder="0" min="0" value="{{ $coupon->num_of_email }}">
                        </fieldset>

                        <fieldset class="form-group">
                            <label class="form-label semibold" for="num_of_storage">
                               Number of Storage
                            </label>
                            <input type="number" class="form-control" name="num_of_storage" id="num_of_storage" placeholder="0" min="0" value="{{ $coupon->num_of_storage }}">
                        </fieldset>

                        @php
                        $package_selected = $coupon->coupon_packages->pluck('package_id')->toArray();
                        @endphp
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="package">
                                Choose Packages
                                <span class="color-red">*</span>
                            </label>
                            @foreach($packages as $row)
                            <div class="checkbox">
                                <input type="checkbox" id="package{{$row->id}}" name="packages[]" value="{{$row->id}}" @if(in_array($row->id, $package_selected)) checked @endif>
                                <label for="package{{$row->id}}">{{$row->name}}</label>
                            </div>
                            @endforeach
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="max_uses">
                                Number of Uses
                            </label>
                            <input type="number" class="form-control" name="max_uses" value="{{$coupon->max_uses}}" id="max_uses" placeholder="Unlimited" min="1">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="type">
                                Type
                                <span class="color-red">*</span>
                            </label>
                            <div class="radio">
                                <input type="radio" id="radio1" name="type" value="1" @if($coupon->is_global == 1) checked @endif>
                                <label for="radio1">Global</label>
                            </div>
                            <div class="radio">
                                <input type="radio" id="radio2" name="type" value="0" @if($coupon->is_global == 0) checked @endif>
                                <label for="radio2">Company wise</label>
                            </div>
                        </fieldset>
                        @php
                        $company_selected = $coupon->coupon_company->pluck('company_id')->toArray();
                        @endphp
                        <fieldset class="form-group companies hidden">
                            <label class="form-label semibold" for="companies">
                                Choose Companies
                            </label>
                            <select id="companies" name="companies[]" class="form-control select2" multiple="">
                                @foreach($companies as $row)
                                <option value="{{$row->id}}" @if(in_array($row->id, $company_selected)) selected @endif>{{$row->name}}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-lg-3"></div>
                </div><!--.row-->
                <div class="row mt-3">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/coupons/edit') }}/{{ $coupon->id }}" class="btn btn-inline btn-secondary pull-left">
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
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
<script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $('.select2').select2();

        $(".date").flatpickr({
            'dateFormat': 'd-m-Y',
            'minDate': 'today'
        });
        var check = $('input[name="type"]:checked').val();
        if(check == 0){
            $('.companies').removeClass('hidden');
        }else{
            $('.companies').addClass('hidden');
        }
    });
    
    $('input[type="radio"]').on('change', function(){
        var check = $(this).val();
        if(check == 0){
            $('.companies').removeClass('hidden');
        }else{
            $('.companies').addClass('hidden');
        }
    });
</script>
@endpush
@endsection