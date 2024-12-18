@extends('admin.layouts.admin')

@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2>Country Setup</h2>
                        <div class="subtitle">Make a list of countries in "Enlisted Countries" that you want to use in your system. Add country from "Other Countries" by changing status.</div>
                    </div>
                    <div class="tbl-cell">
                        <a href="{{ url('admin/countries') }}" class="btn btn-inline btn-secondary pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                    </div>
                </div>
            </div>
        </header>
        <section class="tabs-section">
            <div class="tabs-section-nav">
                <div class="tbl">
                    <ul class="nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" href="#enlisted" data-name="enlisted" role="tab" data-toggle="tab">
                                <span class="nav-link-in">
                                    Enlisted Countries
                                    <span class="label label-pill label-success">{{ count($enlisted) }}</span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#others" data-name="others" role="tab" data-toggle="tab">
                                <span class="nav-link-in">
                                    Other Countries
                                    <span class="label label-pill label-danger">{{ count($others) }}</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div><!--.tabs-section-nav-->

            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="enlisted">
                    <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Flag</th>
                                <th>Name</th>
                                <th>ISO3</th>
                                <th>Currency</th>
                                <th>Status</th>
                                <th>Option</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enlisted as $key => $row)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>
                                    <img class="img-responsive"  style="height: 30px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->iso_3166_2).'.svg' }}" alt="Flag">
                                </td>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->iso_3166_3 }}</td>
                                <td>{{ $row->currency_code }} ({{ $row->currency_symbol }})</td>
                                <td style="text-align: center;">
                                    <input type="checkbox" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                                </td>
                                <td style="text-align: center;">
                                    <span data-link="{{ url('admin/countries/view') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-primary modal_view" data-toggle="tooltip" title="View" data-placement="top">
                                        <span class="fa fa-eye"></span>
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div role="tabpanel" class="tab-pane" id="others">
                    <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Flag</th>
                                <th>Name</th>
                                <th>ISO3</th>
                                <th>Currency</th>
                                <th>Status</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($others as $key => $row)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>
                                    <img class="img-responsive" style="height: 30px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->iso_3166_2).'.svg' }}" alt="Flag">
                                </td>
                                <td>{{ $row->name }}</td>
                                <td>{{ $row->iso_3166_3 }}</td>
                                <td>{{ $row->currency_code }} ({{ $row->currency_symbol }})</td>
                                <td style="text-align: center;">
                                    <input type="checkbox" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                                </td>
                                <td  style="text-align: center;">
                                    <span data-link="{{ url('admin/countries/view') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-primary modal_view" data-toggle="tooltip" title="View" data-placement="top">
                                        <span class="fa fa-eye"></span>
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div><!--.tab-content-->
        </section><!--.tabs-section-->
    </div><!--.container-fluid-->
</div><!--.page-content-->

 

@push('scripts')
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            $('.table').DataTable();
        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Country Information',link); //modal_call(title,route);
        });

        $('.nav-link').on('click',function(){
            var name = $(this).data('name');
            if(name == 'enlisted'){
                $('#others').removeClass('active'); 
                $('#others').attr('aria-expanded',false);
            }else{
                $('#enlisted').removeClass('active'); 
                $('#enlisted').attr('aria-expanded',false);
            }
        });

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/countries/status') }}/"+id;
                var msg_success = 'Status Updated Successfully.';
                var msg_error = 'Something went wrong!';
                $.ajax({
                    url:urll,
                    success: function(data){
                       notify('success',msg_success);
                    },
                    error: function (data) {
                        notify('error',msg_error);
                    }
                });
            },
        });
    </script>
    @include('admin.elements.info_modal')
@endpush
@endsection