 <link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">


<style type="text/css">
  .education_history .btn{
    background: #fff !important;
    font-size: 12px;
    color: #333;
    font-weight: 400;
    border: none;
  } 
  .education_history .btn .fa-graduation-cap{
    color: #625f8b !important;
  } 
  .education_history .btn .fa-graduation-cap:hover{
    color: #f79322 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
  } 
  .education_history ul{
    padding: 5px; 
    width: 500px;
  }

  .education_history .dropdown-toggle:after{
     display: none;
    }

  .requested_history ul{
    padding: 5px; 
    width: 300px;
  }

  .requested_history .dropdown-toggle:after{
     display: none;
    }

  .requested_history .btn{
    background: #fff !important;
    font-size: 12px;
    color: #333;
    font-weight: 400;
    border: none;
  } 
  .requested_history .btn .fa-graduation-cap{
    color: #625f8b !important;
  } 
  .requested_history .btn .fa-user:hover{
    color: #f79322 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
  }
/*//New*/

  .list_table thead tr th {
      font-size: 12px;
      font-weight: 700;
  }
  .list_table tbody tr td {
      font-size: 12.5px;
      font-weight: 400;
  }
  /*.pagination {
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
*/
  
    .inner-box {
        /*display: flex;*/
        align-items: center; 
    }
 
    
    .inner-box .fa:first-child{
        margin-left: 0px;
    }

    .box-1{width: 5% !important;justify-content: center;}
    .box-2{width: 10% !important;justify-content: center;}
    .box-3{width: 14% !important;justify-content: center;}
    .box-4{width: 23% !important;justify-content: center;}
    .box-5{width: 7% !important;justify-content: center;}
    .box-6{width: 8%;justify-content: center;}
    .box-7{width: 25%;justify-content: center;}
    /* .box-8{width: 10%;justify-content: center;}  
    .box-9{width: 14%;justify-content: left;}*/
    .box-10{width:12% !important;justify-content: center;}  
     
    #align_middle {line-height: 52px;text-align: center;}

    select.form-control:not([size]):not([multiple]) {
        height: calc(29px + 3px);
        font-size: small;
    }

    .box-white .upper_box_title{
        margin-bottom: 0px;
        font-size: 1rem;
        font-weight: 600;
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

  .application_accept{
    border-radius: 10px;
    padding: 2px 4px 2px !important;
    font-size: 80% !important;
    font-weight: 300;
    background: #c29b5a !important;
    color: #fff !important;
    cursor: pointer;
    border: 1px solid #c29b5a;
  }
  .application_accept:hover {
    background: #fff !important;
    color: #f79322 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    border: 1px solid #f79322;
}

</style>

<br>
@php
$this_user = Auth::guard('admin')->user();
@endphp
<div class="mt-2">
    @if(count($new_agent) > 0) 

    <section class="student_list">
            <div class="bordered-box">
                <div class="inner-box box-1" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Sl</div>
                <div class="inner-box box-2 text-left" title="Assigned" style="color: rgb(98, 95, 139);background-color: #dedbf1;">
                   Salesperson
                </div>
                <div class="inner-box box-3" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Lead ID</div>
                <div class="inner-box box-4" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Client info</div>

                <div class="inner-box box-7" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Contact info</div>
                <div class="inner-box box-5" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Country</div>
                <div class="inner-box box-10" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Last Activity</div>
                <div class="inner-box box-6" class="width-5" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Profile</div>
               {{--  <div class="inner-box box-7" style="color: rgb(98, 95, 139);background-color: #dedbf1;">End</div>
                <div class="inner-box box-8" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Duration</div> 
                <div class="inner-box box-9" style="color: rgb(98, 95, 139);background-color: #dedbf1;">Profile</div> --}} 
            </div>
             @php
                $serial = $new_agent->perPage() * ($new_agent->currentPage() - 1);
              @endphp
            @foreach($new_agent as $key=>$row)    
            <div class="bottom-box">
                <div class="bordered-box">
                    <div class="inner-box box-1">
                      <div style="float: left; width: 100%;color: rgb(98, 95, 139);">
                        <a title="" href="">{{++$serial}}</a>  
                      </div>
                    </div>
                     <div class="inner-box box-2 text-left">
                        {{-- {{ cn($row, 'added_by.name') }} --}}

                        @if($row->accepted_supervisor_by) 
                        {{-- @if($row->accepted_by_data->attachment_id != null)  
                            <img class="img-responsive circle_img change_accepted_by hand " src="{{ tmp_aws_media($row->accepted_by_data->avatar) }}" alt="{{default_avatar()}}" data-toggle="tooltip" title="{{$row->accepted_by_data->name}} ({{date('j F, Y', strtotime($row->accepted_at))}})" data-placement="top" data-url="{{ url('admin/change_accepted_by_user') }}/{{$row->id}}" />
                          @else 
                            <img class="img-responsive circle_img change_accepted_by hand" src="{{default_avatar()}}" data-toggle="tooltip" title="{{$row->accepted_by_data->name}}" data-placement="top" data-url="{{ url('admin/change_accepted_by_user') }}/{{$row->id}}"/>
                          @endif 
                          --}}
                        @else
                        <label class="label application_accept" data-url="{{ url('admin/sales-suites/application_accept') }}/{{$row->id}}"> Accept</label>
                         {{--  @php
                            $submitted_on = Carbon\Carbon::parse($row->submission_date);
                            $now= Carbon\Carbon::now();
                            $result = $now->diffInDays($submitted_on);
                            $totalhours = $now->diffInHours($submitted_on);
                          @endphp

                          @if($result > 30)
                          <label class="label submit_date_counter">30+ days</label>
                          @elseif($result > 2)
                          <label class="label submit_date_counter">{{$result}} days</label>
                          @else
                          <label class="label submit_date_counter">{{$totalhours}} hours</label>
                          @endif --}}
                        @endif
                     </div>
                      <div class="inner-box box-3 text-left"> 
                            {{ $row->lead_ref_no }}
                      </div>
                      <div class="inner-box box-4 text-left">
                        <strong style="color: #393b3e;font-size: 12px;">{{ @$row->agency_name }}</strong> 
                          
                      </div>

                      <div class="inner-box box-7 text-left">
                      <strong style="color: #393b3e;font-size: 12px;">{{ @$row->main_contact_person }}, {{ @$row->designation }}</strong> <br/> 
                          <i class="fa fa-phone mr-1" style="color: #c3c3c3;"></i>
                          <span style="color: gray;">{{@$row->phone}}</span>
                          &bull;
                           <i class="fa fa-envelope-o mr-1" style="color: #c3c3c3;"></i> 
                         <span style="color: gray;">{{@$row->email}}</span>
                      </div>
                      <div class="inner-box box-5 text-center">
                          @if(!empty($row->country)) 
                            <img class="img-responsive" style="height: 25px; border-radius: 50%; width: 25px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->country['iso_3166_2']).'.svg' }}" alt="Flag" data-toggle="tooltip" title="{{$row->country['name']}}" data-placement="top"> @else N/A 
                          @endif
                      </div>
                      <div class="inner-box box-10">
                           @if($row->last_activity)
                            @foreach($row->last_activity as $activity)
                              @if($loop->last)
                                {{ Carbon\Carbon::parse($activity->created_at)->setTimezone(admin_local_tz())->diffForHumans() }} 
                              @endif
                            @endforeach 
                            @endif
                            <br/>

                            @if($row->agency_task)  
                            @foreach($row->agency_task as $task)
                              @if($task->task_status ==1)
                              @if($loop->last)
                                <i class="fa fa-tasks tex" aria-hidden="true" style="font-size: 12px;"></i>
                              @endif
                              @endif
                            @endforeach
                            @endif
                      </div> 
                      <div class="inner-box box-6 text-center"> 
                          <a href="{{ url('admin/sales-suites/profile')}}/{{ $row->id}}" target="_blank" data-toggle="tooltip" title="" data-original-title="View" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                            <span class="fa fa-eye mr-1"></span>
                        </a> 
                      </div> 
                </div>
            </div>

             @endforeach
              

      <br/>
      <div class="text-center pagaination float-left">
         {{ $new_agent->appends(request()->all())->links() }}
      </div>
       <br/>
        @else
      <div class="col-md-12 text-center mt-3">
        <p class="text-center text-danger">No information found.</p>
      </div>
    @endif
                 
  </section> 



</div>



@include('agent.elements.info_modal')

<script type="text/javascript">
    $('.page-link').on('click',function() {
        $('#load_data').load($(this).attr('href'));
    });
</script>

<script>
$(function(){

    $('[data-toggle="tooltip"]').tooltip(); 

    $('.application_accept').on('click', function(){
      var link = $(this).data('url');
      swal({
            title: "Are you sure you want to accept",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-success",
            confirmButtonText: "Yes, accept",
            cancelButtonText: "No, cancel!",
        });

        $('button.confirm').one('click',function(f){
          f.preventDefault();
            window.location.replace(link);
        });
    }); 
  
});
</script>
