@push('title') Activities Token Report || @endpush
@extends('admin.layouts.admin')

@section('content')
@push('css-head') 
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/bootstrap-select/bootstrap-select.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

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
</style>
@endpush
<div class="page-content" style="padding-top: 50px;">
    <div class="container-fluid">

         <div class="col-lg-12 mt-5">
          <section class="card">
            <div class="card-header">
            Activities Report 
             
            </div>
            <div class="card-block">
              <form id="filter_form" action="{{ url()->current() }}" method="GET"> 
                  <div class="col"> 
                     <div class="row"> 
                      <fieldset class="form-group">
                          <label class="form-label">
                               Date
                          </label>
                          <div class="input-group dateNicon">
                              <input type="text" class="form-control fromDate" name="from" id="from" placeholder="From" data-validation="required" autocomplete="off" value="{{ fDate(old('from'),'d-m-Y')}}">
                              <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                              </span>
                          </div>
                      </fieldset>
                      <fieldset class="form-group dateNicon ml-1">
                        <label class="form-label semibold" style="color: #fff !important;">
                            To
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control toDate" name="to" id="to" placeholder="To" data-validation="required" autocomplete="off" value="{{ fDate(old('to'),'d-m-Y')}}">
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                            </span>
                        </div>
                    </fieldset> 

                    <fieldset class="form-group ml-2" style="width: 23%;">
                         <label class="form-label semibold">
                           User
                        </label>
                         <select class="form-control" data-placeholder="Select user name" name="user" style="width: 100%; height: 38px;">
                            <option value="">Choose user</option>
                           @foreach($users_name as $user)
                            <option value="{{$user->id}}" @if(old('user')==$user->id) selected @endif>
                                {{$user->name}}
                            </option>
                            @endforeach 
                        </select>
                      </fieldset> 

                     <fieldset class="form-group mt-4 ml-4" style="text-align: right;"> 
                        <button type="submit" class="btn btn-inline btn-info btn-sm ladda-button applyBtn mr-0" data-style="expand-right" data-size="s"><span class="ladda-label" style="position: relative;top: -1px;">Search</span><span class="ladda-spinner"></span></button>  
                    </fieldset>
                  </div>
                </div> 
              </form>
            </div>
          </section>
          </div>
          @if($user_activity_list->isNotEmpty())    
           <div class="col-lg-12">
           <section class="card">
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr> 
                  <th width="10%">Token ID</th>
                  <th width="35%">Activity</th>
                  <th width="10%">Date</th>
                  <th width="10%">Time</th>
                  <th width="30%">Actor</th> 
                  <th width="5%">Action</th> 
                </tr>
                </thead>
                <tbody>
                  @foreach($user_activity_list as $key=>$row)
                    <tr> 
                        <td class="text-left font-weight-bold">
                          @if($row->creator_type=='agent')
                            #C{{ cn($row,'token.ticket_number','')}}
                          @endif
                          @if($row->creator_type=='applyuser')
                            #A{{ cn($row,'token.ticket_number','')}}
                          @endif
                          @if($row->creator_type=='franchise')
                            #F{{ cn($row,'token.ticket_number','')}}
                          @endif
                          @if($row->creator_type=='admin')
                             @if(cn($row, 'token.creator_agent', FALSE)) #C{{ cn($row, 'token.ticket_number','')}}  
                             @elseif(cn($row, 'token.creator_applyuser', FALSE)) #A{{ cn($row, 'token.ticket_number','')}} 
                             @elseif(cn($row, 'token.creator_franchise', FALSE)) #F{{ cn($row, 'token.ticket_number','')}} 
                             @else #AD{{ cn($row, 'token.ticket_number','')}}  
                             @endif 
                          @endif

                        </td>  
                        <td class="text-left">
                          @if($row->creator_type=='agent')
                            {{ $row->activity_user_agent ? $row->activity_user_agent->name :'' }} {{ $row->summary }}
                          @elseif($row->creator_type=='applyuser')
                            {{ cn($row, 'activity_user_applyuser.name','') }} {{ $row->summary }}
                          @elseif($row->creator_type=='franchise')
                            {{ cn($row, 'activity_user_franchise.name','') }} {{ $row->summary }}
                          @elseif($row->creator_type=='admin')
                           {{ $row->activity_user ? $row->activity_user->name :'' }} {{ $row->summary }}
                          @endif 
                        </td> 

                        <td class="text-left">{{ utc_to_local(admin_local_tz(), $row->created_at, 'd M Y')}} </td>
                        <td class="text-left">{{ utc_to_local(admin_local_tz(), $row->created_at, 'g:i A')}} </td>
                        <td class="text-left text-bold">
                           @if($row->creator_type=='agent')
                             {{ $row->token->company ? $row->token->company->name :'' }} 
                           @elseif($row->creator_type=='franchise')
                            {{ 'SAMS GLOBAL' }}
                           @elseif($row->creator_type=='applyuser')
                           {{ $row->activity_user_applyuser ? $row->activity_user_applyuser->name :'' }} 
                           @elseif($row->creator_type=='admin')
                           {{ $row->activity_user ? $row->activity_user->name :'' }}
                          @endif
                        </td> 
                        <td class="text-center">
                          <a href="{{ route('admin.tickets-details', $row->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
                             <span class="fa fa-search mr-1"></span>
                        </a> 
                        </td>
                    </tr>
                    @endforeach
                </tbody> 
              </table>
            </div>
          </section>
        </div> 
        @endif  
    </div><!--.container-fluid-->
</div><!--.page-content--> 
 
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
     <script src="{{ asset('/assets/js/lib/bootstrap-select/bootstrap-select.min.js')}}"></script>
    <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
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

        $(function(){
          $(".fromDate,.toDate").flatpickr({
              dateFormat:"d-m-Y",
            });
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