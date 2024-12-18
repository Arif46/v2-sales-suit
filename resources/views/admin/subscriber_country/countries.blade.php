@extends('admin.layouts.admin')

@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
@endpush
<div class="page-content pr-3">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Subscriber Countries</strong></h2>
                    </div>
                </div>
            </div>
        </header>
        <section class="tabs-section">
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="enlisted">
                    <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th class="text-center" style="font-size: 12px;">SL</th>
                                <th class="text-center" style="font-size: 12px;">Flag</th>
                                <th style="font-size: 12px;">Country Name</th>
                                 <th class="text-center" style="font-size: 12px;">Total Ins</th>
                                <th class="text-center" style="font-size: 12px;">Approved Ins</th>
                                <th class="text-center" style="font-size: 12px;">Pending Ins</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($countries as $key => $row)
                            <tr>
                                <td class="text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">{{ ++$key }}</td>
                                <td class="text-center">
                                    {{-- <img class="img-responsive"  style="height: 25px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->iso_3166_2).'.svg' }}" alt="Flag"> --}}
                                    <img src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->iso_3166_2).'.svg' }}" style="width: 25px; height: 25px; border-radius: 40px;" alt="Flag">
                                </td>
                                <td style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">{{ $row->name }}</td>

                                 <td class="text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">@if($row->related_universities()->exists()) 

                                    {{$row->related_universities()->count()}}
                                    @endif
                                </td>
                                
                                <td class="text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">@if($row->related_universities()->exists()) 

                                    {{$row->related_universities()->where('status',1)->count()}}
                                    @endif
                                </td>
                               
                                <td class="text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">@if($row->related_universities()->exists()) 

                                    {{$row->related_universities()->where('status',0)->count()}}
                                    @endif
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