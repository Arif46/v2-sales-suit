@push('title') Archived Token List || @endpush
@extends('admin.layouts.admin')

@section('content')
@push('css-head')
   {{--  <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">

<style type="text/css">

     body{
      font-family: 'Proxima Nova', sans-serif;
    }
    .pagination {
       display: inline-flex;
    }
    .pagination li{ 
        padding: 3px 7px;
    }
    .pagination li.active{
        background: #00a8ff; 
        color: #fff;
        border-radius: 3px;
    }
 

    select.form-control:not([size]):not([multiple]) {
        height: calc(29px + 3px);
        font-size: small;
    } 

    .q_remark_btn {
        padding: 5px;
        border: 1px solid #333;
        float: right;padding: 5px;
        background: #fff;
        border: 1px solid skyblue;
        padding: 3px 5px 1px 5px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer;
    }

    .action_btn {  
        background: #fff;
        border: 1px solid skyblue;
        padding: 3px 5px 1px 5px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer; 
        height: 20px;
        width: 20px;  
    }

.spacing-table { 
  font-size: 15px;
  border-collapse: separate;
  table-layout: fixed;
  width: 100%;
  border-spacing: 0 5px; /* this is the ultimate fix */
}
.spacing-table th {
  text-align: left;
  padding: 5px 15px;
  background-color: #dfdfdf;
}
.spacing-table td {
  border-width: 3px 0;
  /*width: 50%;*/
  border-color: #dddddd;
  border-style:1px solid;
  background-color: #fff;
  color: #000;
  padding: 5px 15px;
}
.spacing-table td:first-child {
  border-left-width: 3px;
  /*border-radius: 5px 0 0 5px;*/
}
.spacing-table td:last-child {
  border-right-width: 3px;
  /*border-radius: 0 5px 5px 0;*/
}
.spacing-table thead {
  display: table;
  table-layout: fixed;
  width: 100%;
}
.spacing-table tbody {
  display: table;
  table-layout: fixed;
  width: 100%;
  border-spacing: 0 10px;
}

.btn-color{
  background-color: #008000;
}

.btn-color:hover {
    color: #008000;
    background-color: #fff;
    border-color: #008000; /*set the color you want here*/
}

.btn-info2{
  background-color: #0a4e56 !important;
  color: #fff !important;
  border-color:#0a4e56 !important; 
}

.btn-ticket{ 
  background-color: #2e58a6 !important;
  color: #fff !important;
  border-color:#2e58a6 !important;
} 

.btn-ticket:hover{
  color: #2e58a6 !important;
  background-color: #fff !important;
  border-color: #2e58a6 !important; 
}
 

.btn-ticket-rounded{ 
  border-radius:25px;
}

.btn-info2:hover{
  color: #0a4e56 !important;
  background-color: #fff !important;
  border-color: #0a4e56 !important; 
}

.btn.dropdown-toggle:after {
    top: 2px;
    position: static;
}

.text-left {
    text-align: left !important;
}

.spacing-table tr th{
  font-weight: bold;
    font-size: 12px;
    border: 1px solid #e9ecef;
    border-bottom: 0;
    background-color: #f6f8fa;
    padding: 6px 10px;
}
.spacing-table tr td{
  font-size: 13px;
  border: 1px solid #e9ecef;
}
.btn.close_drop:after {
  display: none;
}
  .btn.close_drop{
    padding: 0;
  border: none;
  background: none;
  }
  .btn.close_drop:focus{
    background: #fff;
  }
  .priority{
    padding:5px 8px; 
    color:#ffffff;
    font-size: 10px;
    border-radius:4px; 
    text-transform: uppercase;
  }

  .close_status {
    background: darkgrey;
    color: #fff;
    padding: 0.55em .8em;
}
  .franchise-company{
    color:#0c610c;
  } 

  .applyuser-company{
    color:#da7f18;
  }
</style>
@endpush
<div class="page-content" style="padding-top: 50px;">
    <div class="container-fluid">
        <div class="col" style="float:left;position: sticky;top: 50px;background-color: #f2f3f5;padding-top: 50px;">
           
            <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell"> 
                        <span class="badge badge-primary" style="background: none !important;font-size: 18px !important; font-weight: 700; padding: .5rem 0.2rem !important; color: rgb(253 137 22) !important;">Archived Token</span>
                    </div>
                     
                </div>
            </div>
        </header>

        
           <table class="spacing-table table-responsive">
             <tr>
               <th width="8%" class="text-left">Token Ref.</th>
               <th width="20%" class="text-left">Created By</th>
               <th width="20%">Issue</th>  
               <th width="15%" class="text-left">Assigned</th>
               <th width="10%" class="text-left">Last Activity</th>
               <th width="7%" class="text-left">Status</th> 
               <th width="8%" class="text-left">Action</th>
             </tr>
           </table>  
        </div> 

        <section class="ticket_list">
           <div class="container-fluid">
            <table class="spacing-table">
              <tbody>
                @if(!count($tickets)) 
                <tr>
                  <td colspan="6" class="text-center">
                    <span class="text-center text-danger">No data available !</span>
                  </td> 
                </tr>
                @elseif(count($tickets) > 0)
                @foreach($tickets as $key => $row) 
                <tr>
                  <td class="text-center" width="8%">
                   @if($row->creator_agent)
                        <strong> 
                           #{{'C'}}{{ $row->ticket_number }} 
                        </strong> 
                    @endif 
                    @if($row->creator_applyuser)
                        <strong> 
                            #{{'A'}}{{ $row->ticket_number }} 
                        </strong> 
                    @endif

                    @if($row->creator_franchise)
                        <strong> 
                            #{{'F'}}{{ $row->ticket_number }} 
                        </strong> 
                    @endif 
                      @if($row->redo > 0) 
                        @for($i=0; $i<$row->redo; $i++)
                         <i class="fa fa-flag-o" data-toggle="tooltip" title="Reopen"  style="color:#0099CC;"></i> 
                        @endfor 
                    @endif 
                  </td>
                 <td width="20%" class="text-left">
                      @if($row->requester_id)
                        @if($row->created_by_requester->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ aws_media_url($row->created_by_requester->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_requester->name}}"  width="40px" height="40px" alt="Creator">
                        @else
                         <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_requester->name}}">
                      @endif

                      @elseif(@$row->creator_agent->company)

                      {{-- @if(@$row->creator_agent->company->logo_media_id != null)
                          <img class="tooltips1" data-toggle="tooltip1" title=" {{ $row->company ? $row->company->name :'' }}" src="{{ media_url($row->creator_agent->company->logo_media_id) }}" alt="{{@$row->company->name}}" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/nav_logo_crm.png') }}'"/> 
                      @endif --}}
                      <span class="text-justify">{{ cn($row, 'creator_agent.company.name' , '') }}</span>
                      {{-- @else 
                          <img src="{{ url('/assets/custom/img/nav_logo_crm.png') }}" alt="" style="max-width: 180px; height: 65px;" onerror="this.src='{{ no_img() }}'"/>
                      @endif --}}
                      {{-- <img class="tooltips" data-toggle="tooltip" title=" {{ $row->company ? $row->company->name :'' }}" src="{{ url('/assets/custom/img/sams1.png')}}" alt="International Education Counselling Centre (IECC)" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'"> --}}

                       {{-- @if($row->creator_agent->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ aws_media_url($row->creator_agent->attachment_id) }}"  data-toggle="tooltip" title="Created By {{$row->creator_agent->name}}"  width="40px" height="40px" alt="Creator">
                          @else
                          <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="Created By {{$row->creator_agent->name}}"> 
                      @endif --}}

                     {{--  @elseif($row->creator_franchise_id !='') 
                           <span class="text-justify">{{ 'SAMS GLOBAL' }}</span> --}} 
                      @elseif(@$row->creator_franchise) 

                       <span class="text-justify franchise-company">{{ 'SAMS FRANCHISE' }}</span> 
                     
                        {{-- <span class="text-justify franchise-company">{{ cn($row, 'creator_franchise.company.name' , '') }}</span> --}} 
                      @elseif(@$row->creator_applyuser)
                       <span class="text-justify applyuser-company">{{ 'SAMS APPLY' }}</span>
                        {{-- <span class="text-justify applyuser-company">{{ cn($row, 'creator_applyuser.company.name' , '') }}</span> --}}

                      @else
                        {{-- @if($row->created_by_admin->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ aws_media_url($row->created_by_admin->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_admin->name}}"  width="40px" height="40px" alt="Creator" onerror="this.src='{{ 'SAMS' }}'">
                          @else
                          <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_admin->name}}">
                          @endif --}}
                           <span class="ml-1">{{ $row->created_by_admin ? $row->created_by_admin->name : ''}}</span> 
                      @endif

                     
                  </td>
                   <td width="20%" class="text-left">

                   {{-- <p class="tooltips text-dark text-justify" data-toggle="tooltip" title="{{ $row->description }}"> {{ \Illuminate\Support\Str::limit($row->description, $limit = 40, $end = '...') }} </p> --}}
                    {{--  {{substr($row->subject,0,30).' ...'}} --}}

                    {{ $row->problem_area ? $row->problem_area->area :'' }} 

                    @if($row->child_problem_area)
                    <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                         {{ $row->child_problem_area ? $row->child_problem_area->area :'' }}
                    @endif 
                  </td> 
                   <td class="text-center" width="15%">    
                        @if($row->assigned_user) 
                         <img class="rounded-circle tooltips" src="{{ aws_media_url($row->assigned_user->attachment_id) }}"  data-toggle="tooltip" title="{{ $row->assigned_user->name }}"  width="40px" height="40px" alt="Creator">  
                        @endif  
                  </td>
                  <td width="10%" class="text-left"> 
                     @if($row->last_activity)
                    @foreach($row->last_activity as $activity)
                      @if($loop->last)
                        {{ Carbon\Carbon::parse($activity->created_at)->setTimezone(admin_local_tz())->diffForHumans() }} 
                      @endif
                    @endforeach 
                    @endif
                  </td>
                  <td width="7%">
                     <label class="label label-secondary font-weight-bold close_status">Closed</label>
                  </td> 
                  <td width="8%" class="text-center">
                      <a href="{{ route('admin.tickets-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                             <span class="fa fa-search mr-1"></span>
                        </a> 
                  </td>  
                </tr>  
                @endforeach
                @endif
              </tbody>
            </table>
          </div>
      </section>   
       
    </div><!--.container-fluid-->
</div><!--.page-content--> 
 
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
   {{--  <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            // $('.table').DataTable();
        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Level Details',link); //modal_call(title,route);
        }); 
    </script> 
   
    @if ($message = Session::get('success'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg = "{{ $message }}";
            notify('success',msg);
        });
    </script>
    @endif 
    @include('admin.elements.info_modal')
@endpush
@endsection