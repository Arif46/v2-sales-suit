@push('title') Status Wise Token Report || @endpush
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
             Status Wise Report
            </div>
            <div class="card-block">
             <form id="filter_form" action="{{ url()->current() }}" method="GET"> 
                  <div class="col"> 
                     <div class="row">
                     <fieldset class="form-group" style="width: 23%;">
                         <label class="form-label semibold">
                           Company
                        </label>
                         <select class="form-control" data-placeholder="Company" name="company" style="width: 100%; height: 38px;">
                            <option value="">Choose company</option>
                            @foreach($company_name as $company)
                                <option value="{{ $company->id }}" @if(old('company')==$company->id) selected  @endif >{{ $company->name }}</option>
                            @endforeach
                        </select>
                      </fieldset> 
                      <fieldset class="form-group ml-2">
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

                     <fieldset class="form-group mt-4 ml-4" style="text-align: right;"> 
                        <button type="submit" class="btn btn-inline btn-info btn-sm ladda-button applyBtn mr-0" data-style="expand-right" data-size="s"><span class="ladda-label" style="position: relative;top: -1px;">Search</span><span class="ladda-spinner"></span></button>  
                    </fieldset>
                  </div>
                </div> 
              </form>
            </div>
          </section>
          </div> 

        
         <div class="col-lg-12">
          <section class="card">
              <div class="card-header">
                Creation
               {{--  <span class="float-right"><span class="badge badge-success">{{ @$user_creator_list->total() }}</span></span> --}}
              </div>
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr>
                  <th>Token ID</th>
                  <th>Actor</th>
                  <th>Company Name</th>
                  <th>Date</th>
                  <th>Problem Area</th>        
                  <th>Action</th>        
                </tr>
                </thead>
                <tbody>
                  @if($user_creator_list->isEmpty())
                    <tr>
                      <td colspan="6" class="text-center"> <span class="text-danger">No data available !</span></td>
                    </tr>
                  @else
                  @foreach($user_creator_list as $creator)
                   <tr>
                    <td> 
                      @if($creator->creator_type=='agent')
                          #C{{ cn($creator,'token.ticket_number','')}}
                      @endif
                      @if($creator->creator_type=='applyuser')
                          #A{{ cn($creator,'token.ticket_number','')}}
                      @endif
                      @if($creator->creator_type=='franchise')
                          #F{{ cn($creator,'token.ticket_number','')}}
                      @endif
                      @if($creator->creator_type=='admin')
                          @if(cn($creator, 'token.creator_agent', FALSE)) 
                            #C{{ cn($creator, 'token.ticket_number','')}}  
                          @elseif(cn($creator, 'token.creator_applyuser', FALSE)) 
                            #A{{ cn($creator, 'token.ticket_number','')}} 
                          @elseif(cn($creator, 'token.creator_franchise', FALSE)) 
                            #F{{ cn($creator, 'token.ticket_number','')}} 
                          @endif 
                      @endif
                    </td>
                    <td>
                      @if($creator->creator_type=='agent')
                        {{ $creator->activity_user_agent ? $creator->activity_user_agent->name :'' }} 
                      @elseif($creator->creator_type=='franchise')
                        {{ cn($creator, 'activity_user_franchise.name','') }} 
                      @elseif($creator->creator_type=='applyuser')
                        {{ cn($creator, 'activity_user_applyuser.name','') }}
                      @elseif($creator->creator_type=='admin')
                       {{ $creator->activity_user ? $creator->activity_user->name :'' }} 
                      @endif 
                    </td>
                    <td>
                     {{ cn($creator, 'token.company.name', 'SAMS GLOBAL') }}
                    </td>
                    <td>
                      {{ utc_to_local(admin_local_tz(), $creator->created_at, 'd M Y')}}
                      <span class="ml-1">{{ utc_to_local(admin_local_tz(), $creator->created_at, 'g:i A')}}</span>
                    </td>
                    <td>
                      {{ $creator->token->problem_area ? $creator->token->problem_area->area :'' }} 

                    @if($creator->token->child_problem_area)
                         ({{ $creator->token->child_problem_area ? $creator->token->child_problem_area->area :'' }})
                    @endif
                    </td> 
                     <td class="text-center">
                      <a href="{{ route('admin.tickets-details', $creator->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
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
        </div>
        
        <div class="col-lg-12">
          <section class="card">
             <div class="card-header">
                Assigned
              </div>
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr>
                  <th>Token ID</th>
                  <th>Actor</th>
                  <th>Company Name</th>
                  <th>Date</th>
                  <th>Problem Area</th>        
                  <th>Action</th>        
                </tr> 
                </thead>
                <tbody>
                  @if($user_assigned_list->isEmpty())
                     <tr>
                      <td colspan="6" class="text-center"> <span class="text-danger">No data available !</span></td>
                    </tr>
                  @else
                   @foreach($user_assigned_list as $assign)
                   <tr>
                    <td> 
                      @if($assign->creator_type=='agent')
                          #C{{ cn($assign,'token.ticket_number','')}}
                      @endif
                      @if($assign->creator_type=='applyuser')
                          #A{{ cn($assign,'token.ticket_number','')}}
                      @endif
                      @if($assign->creator_type=='franchise')
                          #F{{ cn($assign,'token.ticket_number','')}}
                      @endif
                      @if($assign->creator_type=='admin')
                          @if(cn($assign, 'token.creator_agent', FALSE)) 
                            #C{{ cn($assign, 'token.ticket_number','')}}  
                          @elseif(cn($assign, 'token.creator_applyuser', FALSE)) 
                            #A{{ cn($assign, 'token.ticket_number','')}} 
                          @elseif(cn($assign, 'token.creator_franchise', FALSE)) 
                            #F{{ cn($assign, 'token.ticket_number','')}} 
                          @endif 
                      @endif

                    </td>
                    <td>
                      @if($assign->creator_type=='agent')
                        {{ $assign->activity_user_agent ? $assign->activity_user_agent->name :'' }} 
                      @elseif($assign->creator_type=='franchise')
                        {{ cn($assign, 'activity_user_franchise.name','') }}
                      @elseif($assign->creator_type=='applyuser')
                        {{ cn($assign, 'activity_user_applyuser.name','') }}
                      @elseif($assign->creator_type=='admin')
                       {{ $assign->activity_user ? $assign->activity_user->name :'' }} 
                      @endif 
                    </td>
                    <td>  
                      {{ cn($assign, 'token.company.name', 'SAMS GLOBAL') }}
                    </td>
                    <td>
                      {{ utc_to_local(admin_local_tz(), $assign->created_at, 'd M Y')}}
                       <span class="ml-1">{{ utc_to_local(admin_local_tz(), $assign->created_at, 'g:i A')}}</span>
                    </td>
                    <td>
                      {{ $assign->token->problem_area ? $assign->token->problem_area->area :'' }} 

                    @if($assign->token->child_problem_area)
                         ({{ $assign->token->child_problem_area ? $assign->token->child_problem_area->area :'' }})
                    @endif
                    </td> 
                    <td class="text-center">
                      <a href="{{ route('admin.tickets-details', $assign->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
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
        </div>
        
        <div class="col-lg-12">
          <section class="card">
            <div class="card-header">
                Working
              </div>
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr>
                  <th>Token ID</th>
                  <th>Actor</th>
                  <th>Company Name</th>
                  <th>Date</th>
                  <th>Problem Area</th>        
                  <th>Action</th>        
                </tr>
                </thead>
                <tbody>
                   @if($user_working_list->isEmpty())
                    <tr>
                      <td colspan="6" class="text-center"> <span class="text-danger">No data available !</span></td>
                    </tr>
                  @else
                    @foreach($user_working_list as $working)
                   <tr>
                    <td> 
                      @if($working->creator_type=='agent')
                          #C{{ cn($working,'token.ticket_number','')}}
                      @endif
                      @if($working->creator_type=='applyuser')
                          #A{{ cn($working,'token.ticket_number','')}}
                      @endif
                      @if($working->creator_type=='franchise')
                          #F{{ cn($working,'token.ticket_number','')}}
                      @endif
                      @if($working->creator_type=='admin')
                          @if(cn($working, 'token.creator_agent', FALSE)) 
                            #C{{ cn($working, 'token.ticket_number','')}}  
                          @elseif(cn($working, 'token.creator_applyuser', FALSE)) 
                            #A{{ cn($working, 'token.ticket_number','')}} 
                          @elseif(cn($working, 'token.creator_franchise', FALSE)) 
                            #F{{ cn($working, 'token.ticket_number','')}} 
                          @endif 
                      @endif
                    </td>
                    <td>
                      @if($working->creator_type=='agent')
                        {{ $working->activity_user_agent ? $working->activity_user_agent->name :'' }}
                      @elseif($working->creator_type=='franchise')
                        {{ cn($working, 'activity_user_franchise.name','') }} 
                      @elseif($working->creator_type=='applyuser')
                        {{ cn($working, 'activity_user_applyuser.name','') }}
                      @elseif($working->creator_type=='admin')
                       {{ $working->activity_user ? $working->activity_user->name :'' }} 
                      @endif 
                    </td>
                    <td>  
                      {{ cn($working, 'token.company.name', 'SAMS GLOBAL') }}
                    </td>
                    <td>
                      {{ utc_to_local(admin_local_tz(), $working->created_at, 'd M Y')}}
                       <span class="ml-1">{{ utc_to_local(admin_local_tz(), $working->created_at, 'g:i A')}}</span>
                    </td>
                    <td>
                      {{ $working->token->problem_area ? $working->token->problem_area->area :'' }} 

                    @if($working->token->child_problem_area)
                         ({{ $working->token->child_problem_area ? $working->token->child_problem_area->area :'' }})
                    @endif
                    </td> 
                    <td class="text-center">
                      <a href="{{ route('admin.tickets-details', $working->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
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
        </div>
         


        
        <div class="col-lg-12">
          <section class="card">
              <div class="card-header">
                Fixed
              </div>
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr>
                  <th>Token ID</th>
                  <th>Actor</th>
                  <th>Company Name</th>
                  <th>Date</th>
                  <th>Problem Area</th>        
                  <th>Action</th>        
                </tr>
                </thead>
                <tbody>
                  @if($user_fixed_list->isEmpty())
                    <tr>
                      <td colspan="6" class="text-center"> <span class="text-danger">No data available !</span></td>
                    </tr>
                  @else
                  @foreach($user_fixed_list as $fixed)
                   <tr>
                    <td> 
                      @if($fixed->creator_type=='agent')
                          #C{{ cn($fixed,'token.ticket_number','')}}
                      @endif
                      @if($fixed->creator_type=='applyuser')
                          #A{{ cn($fixed,'token.ticket_number','')}}
                      @endif
                      @if($fixed->creator_type=='franchise')
                          #F{{ cn($fixed,'token.ticket_number','')}}
                      @endif
                      @if($fixed->creator_type=='admin')
                          @if(cn($fixed, 'token.creator_agent', FALSE)) 
                            #C{{ cn($fixed, 'token.ticket_number','')}}  
                          @elseif(cn($fixed, 'token.creator_applyuser', FALSE)) 
                            #A{{ cn($fixed, 'token.ticket_number','')}} 
                          @elseif(cn($fixed, 'token.creator_franchise', FALSE)) 
                            #F{{ cn($fixed, 'token.ticket_number','')}} 
                          @endif 
                      @endif
                    </td>
                    <td>
                      @if($fixed->creator_type=='agent')
                        {{ $fixed->activity_user_agent ? $fixed->activity_user_agent->name :'' }}
                      @elseif($fixed->creator_type=='franchise')
                        {{ cn($fixed, 'activity_user_franchise.name','') }} 
                      @elseif($fixed->creator_type=='applyuser')
                        {{ cn($fixed, 'activity_user_applyuser.name','') }}
                      @elseif($fixed->creator_type=='admin')
                       {{ $fixed->activity_user ? $fixed->activity_user->name :'' }} 
                      @endif 
                    </td>
                    <td>  
                     {{ cn($fixed, 'token.company.name', 'SAMS GLOBAL') }} 
                    </td>
                    <td>
                      {{ utc_to_local(admin_local_tz(), $fixed->created_at, 'd M Y')}}
                      <span class="ml-1"> {{ utc_to_local(admin_local_tz(), $fixed->created_at, 'g:i A')}}</span>
                    </td>
                    <td>
                      {{ $fixed->token->problem_area ? $fixed->token->problem_area->area :'' }} 

                    @if($fixed->token->child_problem_area)
                         ({{ $fixed->token->child_problem_area ? $fixed->token->child_problem_area->area :'' }})
                    @endif
                    </td> 
                    <td class="text-center">
                      <a href="{{ route('admin.tickets-details', $fixed->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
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
        </div>
        

        <div class="col-lg-12">
          <section class="card">
              <div class="card-header">
                Closed
              </div>
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr>
                  <th>Token ID</th>
                  <th>Actor</th>
                  <th>Company Name</th>
                  <th>Date</th>
                  <th>Problem Area</th>        
                  <th>Action</th>        
                </tr>
                </thead>
                <tbody>
                  @if($user_closed_list->isEmpty())
                    <tr>
                      <td colspan="6" class="text-center"> <span class="text-danger">No data available !</span></td>
                    </tr>
                  @else
                  @foreach($user_closed_list as $closed)
                   <tr>
                    <td>   
                        @if(cn($closed, 'token.creator_agent', FALSE)) 
                          #C{{ cn($closed, 'token.ticket_number','')}}  
                        @elseif(cn($closed, 'token.creator_applyuser', FALSE)) 
                          #A{{ cn($closed, 'token.ticket_number','')}} 
                        @elseif(cn($closed, 'token.creator_franchise', FALSE)) 
                          #F{{ cn($closed, 'token.ticket_number','')}} 
                        @endif  
                    </td>
                    <td>
                      @if($closed->creator_type=='agent')
                        {{ $closed->activity_user_agent ? $closed->activity_user_agent->name :'' }}
                      @elseif($closed->creator_type=='franchise')
                        {{ cn($closed, 'activity_user_franchise.name','') }}
                      @elseif($closed->creator_type=='applyuser')
                        {{ cn($closed, 'activity_user_applyuser.name','') }} 
                      @elseif($closed->creator_type=='admin')
                       {{ $closed->activity_user ? $closed->activity_user->name :'' }} 
                      @endif 
                    </td>
                    <td>  
                     {{ cn($closed, 'token.company.name', 'SAMS GLOBAL') }}
                    </td>
                    <td>
                      {{ utc_to_local(admin_local_tz(), $closed->created_at, 'd M Y')}}
                      <span class="ml-1"> {{ utc_to_local(admin_local_tz(), $closed->created_at, 'g:i A')}}</span>
                    </td>
                    <td>
                      {{ $closed->token->problem_area ? $closed->token->problem_area->area :'' }} 

                    @if($closed->token->child_problem_area)
                         ({{ $closed->token->child_problem_area ? $closed->token->child_problem_area->area :'' }})
                    @endif
                    </td> 
                    <td class="text-center">
                      <a href="{{ route('admin.tickets-details', $closed->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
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
        </div>
       

        <div class="col-lg-12">
          <section class="card">
              <div class="card-header">
                Comment
              </div>
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr>
                  <th>Token ID</th>
                  <th>Actor</th>
                  <th>Company Name</th>
                  <th>Date</th>
                  <th>Problem Area</th>        
                  <th>Action</th>        
                </tr>
                </thead>
                <tbody>
                  @if($user_comment_list->isEmpty())
                    <tr>
                      <td colspan="6" class="text-center"> <span class="text-danger">No data available !</span></td>
                    </tr>
                  @else
                   @foreach($user_comment_list as $comment)
                   <tr>
                    <td> 
                      @if($comment->creator_type=='agent')
                          #C{{ cn($comment,'token.ticket_number','')}}
                      @endif
                      @if($comment->creator_type=='applyuser')
                          #A{{ cn($comment,'token.ticket_number','')}}
                      @endif
                      @if($comment->creator_type=='franchise')
                          #F{{ cn($comment,'token.ticket_number','')}}
                      @endif
                      @if($comment->creator_type=='admin')
                          @if(cn($comment, 'token.creator_agent', FALSE)) 
                            #C{{ cn($comment, 'token.ticket_number','')}}  
                          @elseif(cn($comment, 'token.creator_applyuser', FALSE)) 
                            #A{{ cn($comment, 'token.ticket_number','')}} 
                          @elseif(cn($comment, 'token.creator_franchise', FALSE)) 
                            #F{{ cn($comment, 'token.ticket_number','')}} 
                          @endif 
                      @endif
                    </td>
                    <td>
                      @if($comment->creator_type=='agent')
                        {{ $comment->activity_user_agent ? $comment->activity_user_agent->name :'' }}
                      @elseif($comment->creator_type=='franchise')
                        {{ cn($comment, 'activity_user_franchise.name','') }} 
                      @elseif($comment->creator_type=='applyuser')
                        {{ cn($comment, 'activity_user_applyuser.name','') }} 

                      @elseif($comment->creator_type=='admin')
                       {{ $comment->activity_user ? $comment->activity_user->name :'' }} 
                      @endif 
                    </td>
                    <td>  
                      {{ cn($comment, 'token.company.name', 'SAMS GLOBAL') }} 
                    </td>
                    <td>
                      {{ utc_to_local(admin_local_tz(), $comment->created_at, 'd M Y')}}
                       <span class="ml-1">{{ utc_to_local(admin_local_tz(), $comment->created_at, 'g:i A')}}</span>
                    </td>
                    <td>
                      {{ $comment->token->problem_area ? $comment->token->problem_area->area :'' }} 

                    @if($comment->token->child_problem_area)
                         ({{ $comment->token->child_problem_area ? $comment->token->child_problem_area->area :'' }})
                    @endif
                    </td> 

                    <td class="text-center">
                      <a href="{{ route('admin.tickets-details', $comment->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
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
        </div>
        

        <div class="col-lg-12">
          <section class="card">
            <div class="card-header">
                Reassigned
              </div>
            <div class="card-block">
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px">
                <thead>
                <tr>
                  <th>Token ID</th>
                  <th>Actor</th>
                  <th>Company Name</th>
                  <th>Date</th>
                  <th>Problem Area</th>        
                  <th>Action</th>        
                </tr>
                </thead>
                <tbody>
                  @if($user_reassigned_list->isEmpty())
                    <tr>
                      <td colspan="6" class="text-center"> <span class="text-danger">No data available !</span></td>
                    </tr>
                  @else
                   @foreach($user_reassigned_list as $reassigned)
                   <tr>
                    <td> 
                      @if($reassigned->creator_type=='agent')
                          #C{{ cn($reassigned,'token.ticket_number','')}}
                      @endif
                      @if($reassigned->creator_type=='applyuser')
                          #A{{ cn($reassigned,'token.ticket_number','')}}
                      @endif
                      @if($reassigned->creator_type=='franchise')
                          #F{{ cn($reassigned,'token.ticket_number','')}}
                      @endif
                      @if($reassigned->creator_type=='admin')
                          @if(cn($reassigned, 'token.creator_agent', FALSE)) 
                            #C{{ cn($reassigned, 'token.ticket_number','')}}  
                          @elseif(cn($reassigned, 'token.creator_applyuser', FALSE)) 
                            #A{{ cn($reassigned, 'token.ticket_number','')}} 
                          @elseif(cn($reassigned, 'token.creator_franchise', FALSE)) 
                            #F{{ cn($reassigned, 'token.ticket_number','')}} 
                          @endif 
                      @endif

                    </td>
                    <td>
                      @if($reassigned->creator_type=='agent')
                        {{ $reassigned->activity_user_agent ? $reassigned->activity_user_agent->name :'' }} 
                        
                      @elseif($reassigned->creator_type=='franchise')
                        {{ cn($reassigned, 'activity_user_franchise.name','') }}
                      @elseif($reassigned->creator_type=='applyuser')
                        {{ cn($reassigned, 'activity_user_applyuser.name','') }} 

                      @elseif($reassigned->creator_type=='admin')
                       {{ $reassigned->activity_user ? $reassigned->activity_user->name :'' }} 
                      @endif 
                    </td>
                    <td> 
                     {{ cn($reassigned, 'token.company.name', 'SAMS GLOBAL') }} 
                    </td>
                    <td>
                      {{ utc_to_local(admin_local_tz(), $reassigned->created_at, 'd M Y')}}
                       <span class="ml-1">{{ utc_to_local(admin_local_tz(), $reassigned->created_at, 'g:i A')}}</span>
                    </td>
                    <td>
                      {{ $reassigned->token->problem_area ? $reassigned->token->problem_area->area :'' }} 

                    @if($reassigned->token->child_problem_area)
                         ({{ $reassigned->token->child_problem_area ? $reassigned->token->child_problem_area->area :'' }})
                    @endif
                    </td> 
                    <td class="text-center">
                      <a href="{{ route('admin.tickets-details', $reassigned->module_id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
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
        </div> 
       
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