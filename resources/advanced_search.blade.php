
@push('title')Advanced Search || @endpush
@extends('agent.layouts.admin')
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/bootstrap-select/bootstrap-select.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/css/lead_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/css/custom_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/custom/datepicker/jquery-ui.css') }}">


    <style type="text/css">
        .top-head{
            border-right: 1px solid #bfb7b747;
            border-bottom: 1px solid #bfb7b747;
        }
        .top-head h3{
            font-weight: 600;
            font-size: 22px;
            padding-top: 12px;
            margin:0px;
        }
        .top-head p{
            font-weight: 400;
            font-size: 17px;
            color: #000;
            margin: 0px;
            padding-bottom: 12px;
        }
        .top-head p i{
            font-size: 15px;
            color: #e45a5aeb;
        }
        .select2-container--default .user-item img, 
        .select2-container--white .user-item img {
            width: 22px;
            height: 22px;
            left: -4px;
            -webkit-border-radius: 5% !important;
            border-radius: 5% !important;
        }
        .control-panel .page-content {
          padding-right: 10px;
        }
      
        .form-control,.select2-selection__rendered{
            font-size: 14px !important;
    color: #a5a5a5 !important;
    font-weight: 500;
        }
        span.label-default{
              margin: 6px 0;
        }
        .text-orange{
            color: orange !important;
        }
        .text-red{
            color: red !important;
        }

        /* download btn */
        .buttons-html5{
            margin-right: 7px;
            border-radius: 3px !important;
            background: #00a8ff !important;
            border:0px !important;
            padding: 6px 13px !important;
        }
        #advance_search_wrapper .btn.btn-secondary{color: #fff !important;}
    </style>
@endpush
    <div class="page-content">
        <section>
            {!!Form::open(array('route'=>'advancedsearch','method'=>'GET'))!!}
            <div class="row">
                <div class="col-md-12 mx-auto">
                    <div class="box-white">      
                        <div class="row mb-3">
                            <div class="col-12">
                                 <h5>Lead Advance Search</h5>
                            </div>
                        </div>
                        <div class="row mb-3">
                          
                            <div class="col-md-4">
                                <!-- <label>Office</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2-photo select2" name="office" id="office">
                                        <option value="none" data-photo="{{ asset('/assets/custom/img/status_icon/clean.png')}}" style="color: #a55424;">Office</option>
                                        @foreach($office as $row)
                                            <option @if($row->id==$data_office) {{'selected'}} @endif value="{{$row->id}}" data-photo="{{ asset('/uploads/offices_image/logo').'/'.$row->logo }}">{{$row->name}}</option>

                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-4">
                            <!-- <label> Market Country</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2-photo select2" name="destination" id="destination">
                                        <option value="none" data-photo="{{ asset('/assets/custom/img/status_icon/clean.png')}}" style="color: #a55424;">Destination</option>
                                        @foreach ($m_countries as $row)
                                            <option @if($row->id==$data_destination) {{'selected'}} @endif data-photo="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->iso_3166_2).'.svg' }}" value="{{ $row->id }}">{{ $row->name }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-4">
                                
                              <!--   <label>Priority</label> -->
                                <fieldset class="form-group">
                                   <select class="form-control select2-photo select2" name="status" id="priority_status">
                                        <option value="none" data-photo="{{ asset('/assets/custom/img/status_icon/clean.png')}}" style="color: #a55424;">Potential Status </option>
                                        <option @if($data_status==1) {{'selected'}} @endif value="1" data-photo="{{ asset('/assets/custom/img/status_icon/priority.png')}}">IECC Priority</option>
                                        <option @if($data_status==2) {{'selected'}} @endif value="2" data-photo="{{ asset('/assets/custom/img/status_icon/regular.png')}}">Regular</option>
                                        <option @if($data_status==3) {{'selected'}} @endif value="3" data-photo="{{ asset('/assets/custom/img/status_icon/potential.png')}}">Potential</option>
                                        <option @if($data_status==4) {{'selected'}} @endif value="4" data-photo="{{ asset('/assets/custom/img/status_icon/positive.png')}}">Positive</option>
                                        <option @if($data_status==5) {{'selected'}} @endif value="5" data-photo="{{ asset('/assets/custom/img/status_icon/deferral.png')}}">Deferral</option>
                                        <option @if($data_status==6) {{'selected'}} @endif value="6" data-photo="{{ asset('/assets/custom/img/status_icon/dropped.png')}}">Not Prospective</option>
                                        <option @if($data_status==7) {{'selected'}} @endif value="7" data-photo="{{ asset('/assets/custom/img/status_icon/follow.png')}}">Follow Up</option>
                                    </select>
                                </fieldset>
                            
                            </div>

                        </div>
                        
                        <div class="row">
                           
                            <div class="col-md-4">
                                <!-- <label> University</label> -->
                                <fieldset class="form-group" id="uni_div">
                                    <select class="form-control select2" name="university" id="university">
                                        <option value="none" style="color: #a55424;">University </option>
                                        @foreach($universities as $row)
                                        <option @if($row->id==$ru) {{ 'selected' }} @endif value="{{ $row->id }}">{{ $row->name }} </option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-4">
                                <!-- <label>Group</label> -->
                                <fieldset class="form-group" id="group_div">
                                    <select class="form-control select2" name="group_id" id="group_id">
                                        <option value="none" style="color: #a55424;">Group </option>
                                        @foreach($groups as $row)
                                        <option @if($row->id==$data_group_id) {{ 'selected' }} @endif value="{{ $row->id }}">{{ $row->name }} </option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-4">
                                <!--  <label>Level</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2" name="level" id="level">
                                        <option value="none" style="color: #a55424;">Level</option>
                                        @foreach($level as $row)
                                            <option @if($row->id == $data_level) {{'selected'}} @endif value="{{$row->id}}">{{$row->name}}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                        </div>

                      
                        
                        
                        
                        
                    
                       
                        <div class="row">
                            <div class="col-md-4">
                              <!--  <label>  Application Status</label> -->
                               <fieldset class="form-group">
                                    <select class="form-control select2" name="app_status" id="app_status">

                                        <option value="none" style="color: #a55424;">Application Status </option>
                                        @foreach($statuses as $row)
                                        @if($row->type==1)
                                        <option @if($row->id == $data_app_status) {{ 'selected' }} @endif value="{{ $row->id }}">{{ $row->name }} </option>
                                        @endif
                                        @endforeach
                                       
                                    </select>
                                </fieldset>
                           </div>
                           <div class="col-md-4">
                                <!-- <label>University Decision</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2" name="uni_decision" id="uni_decision">
                                        <option value="none" style="color: #a55424;">University Decision </option>
                                        @foreach($statuses as $row)
                                        @if($row->type==3)
                                        <option @if($row->id == $data_uni_decision) {{ 'selected' }} @endif value="{{ $row->id }}">{{ $row->name }} </option>
                                        @endif
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-4">
                                <!-- <label>Student Decision</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2" name="stu_decision" id="stu_decision">
                                        <option value="none" style="color: #a55424;">Student Decision </option>
                                        @foreach($statuses as $row)
                                        @if($row->type==2)
                                        <option @if($row->id == $data_stu_decision) {{ 'selected' }} @endif value="{{ $row->id }}">{{ $row->name }} </option>
                                        @endif
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                        
                       
                        <div class="row">
                            <div class="col-md-4">
                                <!-- <label>Subagent/ Source</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2" name="subagent" id="subagent">
                                        <option value="none"  style="color: #a55424;">Subagent </option>
                                        @foreach($subagent as $row)
                                        <option value="{{ $row->id }}">{{ $row->name }} </option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-4">
                                <!-- <label>Nationality</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2" name="nationality" id="nationality">
                                        <option value="none" style="color: #a55424;">Nationality</option>
                                        @foreach($nationalities as $row)
                                            <option @if($row->id==$data_nationality) {{'selected'}} @endif  data-photo="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->iso_3166_2).'.svg' }}" value="{{$row->id}}">{{$row->name}}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-4">
                                <!-- <label>Event</label> -->
                                <fieldset class="form-group">
                                    <select class="form-control select2" name="event" id="event">
                                        <option value="none" style="color: #a55424;">Event</option>
                                        @foreach($events as $row)
                                            <option @if($row->id==$data_event) {{'selected'}} @endif value="{{$row->id}}">{{$row->title}}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            
                        </div>
                        
                        
                       <div class="row">
                            
                            <div class="col-md-6">
                               <!-- <label> Start Date</label> -->
                               <fieldset class="form-group">
                                    <div class="input-group" style="height: 39px;">
                                        <input type="text" class="form-control date" id="from" name="from" value="{{ $data_from }}" autocomplete="off" placeholder="Start From">
                                        <div class="input-group-addon">
                                            To
                                        </div>
                                        <input type="text" class="form-control date" id="to" name="to" value="{{ $data_to }}" autocomplete="off" placeholder="Start To">&nbsp;&nbsp; <span>                                     
                                    </div>
                                </fieldset>
                            </div>
                            <div class="col-md-3">
                                <!-- <label>First Name</label> -->
                                <input type="text" name="first_name" placeholder="First Name" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <!-- <label>Last Name</label> -->
                                <input type="text" name="last_name" placeholder="Last Name" class="form-control">
                            </div>
                            <div class="col-md-6 mx-auto mb-4">
                                <!-- <label>Last Name</label> -->
                                <input type="text" name="uni_ref_no" placeholder="Uni Ref Number" value="{{ old('uni_ref_no') }}" class="form-control">
                            </div>

                             <div class="col-md-6 mx-auto mb-4">
                                <!-- <label>Last Name</label> -->
                                   <fieldset class="form-group">
                                    <select class="form-control" name="channel">
                                        <option value="none" style="color: #a55424;">Select Channel</option>
                                        @foreach($channel as $row)
                                            <option @if($row->id==@$data_channel) {{'selected'}} @endif value="{{$row->id}}">{{$row->name}}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            
                        </div>
    
                        <div class="row">
                            <div class="col-md-3"></div>
                            <div class="col-md-9">
                                <button type="submit" class="btn btn-secondary pull-left mr-2">Search</button>
                                <a href="{{ route('advancedsearch') }}" class="btn btn-warning pull-left mr-2">Reset</a>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>
           
            {!! Form::close() !!}

           
        </section>
       <section>
           <div class="row">
                
                <div class="col-md-12">
                    <div class="box-white" >
                       <h5>Advance Search Result: @if($lead_details->count()>0) {{ $lead_details->count() }} Records Found. @endif</h5>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-responsive" id="advance_search">
                                <thead>
                                    <tr>
                                        <th>IECC Ref</th>
                                        <th>Name</th>
                                        <th>Institute</th> 
                                        <th>Uni Ref</th>
                                        <th>Level</th>
                                        <th>Start Date</th>
                                        <th>Course Title</th>
                                        <th>App Status</th>
                                        <th class="text-center">Uni Decision</th>
                                        <th class="text-center">Std Decision</th>
                                        <th class="text-center"  style="width:20%">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($lead_details->count()>0)

                                    @foreach($lead_details as $key=>$row)
                                    <tr>
                                <td class="text-left" style="width: 7% !important;">
                                {{ $row->query_number }}<br/>
                                
                                                              
                                @if($row->file_number != null)
                                <hr style="border-top-color: #fafcfd; margin: 3px 0px;">
                                <div class="text-left" style="font-size: 10px;">
                                    <a href="{{ url('agent/leads/profile') }}/{{ $row->id }}" target="_blink">
                                        <strong>FN: </strong> {{ $row->file_number }}
                                    </a>
                                </div>
                                @endif
                            </td>
                                        <td>
                                            {{--name --}}
                                        <span class="">
                                             {{ $row->given_name }} {{ $row->family_name }} 
                                        </span>
                                          <br/>
                                            <img class="img-responsive" style="height: 12px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(@$row->cflag).'.svg' }}" alt="Flag" data-toggle="tooltip" title="{{@$row->nationality}}" data-placement="left">
                                             @if($row->subagent_name !='')
                                             <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{ $row->subagent_name }} @endif
                                        </td>
                                        <td> @if($row->prog>0) <img class="img-responsive" style="height: 12px;" src="{{ asset('/assets/custom/img/icons/l-icon.png')}}" alt="Progression">  @endif
                                            <span class="@if($row->es == 1) {{'text-orange'}} @elseif($row->es == 2) {{ 'text-red' }} @endif">{{ $row->uni_name }}</span> <br/>
                                            
                                           
                                            @if($row->group_name !='' || $row->group_name != NULL)
                                            
                                           <span class="label label-default" style="font-size: 11px; padding-bottom: 3px;">
                                                
                                                {{ $row->group_name }} 
                                            </span>
                                            <br/>
                                            @endif 
                                             <img class="img-responsive" style="height: 12px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower(@$row->mflag).'.svg' }}" alt="Flag" data-toggle="tooltip" title="{{@$row->market}}" data-placement="left">
                                           

                                        </td>
                                       
                                        <td>
                                             {{-- uni ref --}}
                                           {{ $row->uni_ref_no }} 
                                        </td>
                                        <td>
                                            {{-- level --}}
                                            {{ $row->level_name }}
                                        </td>
                                        <td>
                                             {{-- start date --}}
                                             {{ date('M Y',strtotime($row->start_date)) }}
                                        </td>
                                        <td>
                                           {{-- subject --}}
                                           {{ $row->subject }}
                                        </td>
                                        <td>
                                            {{--  Application Status --}}
                                            {{ $row->status_name }}
                                        </td>
                                        <td>
                                            {{-- Uni Decision --}}
                                            {{ $row->uni_decision }}
                                        </td>

                                        <td>
                                            {{ $row->student_decision }}
                                        </td>

                                        <td>
                                        
                                        {{ $row->en_rem }}
                                        </td>
                                      
                                        
                                         
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody> 
                            </table>
                           
                        </div>
                        
                    </div>
                </div>
                @if($lead_details->count()>0)
               {{$lead_details->appends(request()->input())->links()}}
               @endif
                
                

            
            </div>
       </section>
        
    </div><!--.page-content-->

    

@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-select/bootstrap-select.min.js')}}"></script>
    <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>

    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/moment/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
        var dt1 = $("#from").val();
          $("#from").datepicker({
            changeMonth: true,
            changeYear: true,
            yearRange: "c-100:c+10", 
            dateFormat:"dd-mm-yy",
            onSelect: function (selected) {
              var dt1 = $("#from").datepicker("getDate");
              $("#to").datepicker("option", "minDate", dt1);
            }                                 
        });
          $("#to").datepicker({
           changeMonth: true,
            changeYear: true,
            yearRange: "c-100:c+10", 
            dateFormat:"dd-mm-yy",
            onSelect: function (selected) {
              var dt1 = $("#from").datepicker("getDate");
              $("#to").datepicker("option", "minDate", dt1);
            }
          });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('[data-toggle="tooltip"]').tooltip();
           
            $("input[type='checkbox']").rcSwitcher();
            $(".last_remarks").popover({ trigger: "hover" });
        });
        $(document).ready(function(){
            $('.select2').select2();
        });

        $('#destination').on('change', function(){
            var base = $('#base').val();
            var destination = $('#destination option:selected').val();
            $('#uni_div').load(base + '/agent/leads/reports/get_universities/'+destination);
            $('#group_div').load(base + '/agent/leads/reports/get_groups/'+destination);
        });

        $('.modal_view').on('click', function () {
            var link = $(this).data('link');
            modal_call('Lead Details', link); //modal_call(title,route);
        });

        $("input[type='checkbox']").rcSwitcher().on({
            'toggle.rcSwitcher': function (e, dataObj, changeType) {
                var id = $(this).data('id');
                var urll = "{{ url('agent/leads/status') }}/" + id;
                var msg_success = 'Status Updated Successfully.';
                var msg_error = 'Something went wrong!';
                $.ajax({
                    url: urll,
                    success: function (data) {
                        notify('success', msg_success);
                    },
                    error: function (data) {
                        notify('error', msg_error);
                    }
                });
            },
        });
    </script>
    <script type="text/javascript">
        // Search box input clear 
        $('#btn_clear_input').click(function(e)
        {
            $('#status option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#status option:first").select2().attr('selected','selected').trigger('change.select2');
            $('#destination option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#destination option:first").select2().attr('selected','selected').trigger('change.select2');
            $('#nationality option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#nationality option:first").select2().attr('selected','selected').trigger('change.select2');
            $('#payment option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#payment option:first").select2().attr('selected','selected').trigger('change.select2');
            $('#office option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#office option:first").select2().attr('selected','selected').trigger('change.select2');
            $('#subagent option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#subagent option:first").select2().attr('selected','selected').trigger('change.select2');
            $('#channel option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#channel option:first").select2().attr('selected','selected').trigger('change.select2');

            $('#level option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#level option:first").select2().attr('selected','selected').trigger('change.select2');

            $('#user option').each(
                function() {
                    $(this).removeAttr('selected');
                }
            );
            $("#user option:first").select2().attr('selected','selected').trigger('change.select2');
            

            $('#from').val('');
            $('#to').val('');
        });
        $("#btn_more").on("click", function () {
            var condition = $('#btn_more').html();
            if (condition=="More") {
                $('#more_search').removeClass('hidden');
                $('#btn_more').html('Hide');
            }else{
                $('#more_search').addClass('hidden');
                $('#btn_more').html('More');
            }
        });
    </script>
    @if ($message = Session::get('success'))
        <script type="text/javascript">
            $(document).ready(function () {
                var msg = "{{ $message }}";
                notify('success', msg);
            });
        </script>
    @endif
    @include('agent.elements.info_modal')
    {{-- Data tables--}}
    <script type="text/javascript">
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            $('.select2').select2();
            $('#advance_search').DataTable( {
                "ordering": false,
                'bPaginate': false,
                'info': false,
                dom: 'Bfrtip',
                buttons: [
                    'csv', 'excel', 'pdf'
                ]
            } );

            
        });
    </script>
@endpush
@endsection