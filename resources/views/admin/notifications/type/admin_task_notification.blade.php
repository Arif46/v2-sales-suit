<style type="text/css">
    .file_no{
        border-bottom: none !important;
        color: #4c4c4c !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .file_no:hover{
        border-bottom: none !important;
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        /*background: #dbe4ea !important;*/
        /*background: aliceblue !important;*/
    }
    /*.site-header .dropdown-menu-notif .dropdown-menu-notif-item .dot{
        display: none;
    }

    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        padding: 8px 15px 8px 50px !important;
        border-bottom: .5px dashed #e3e8ec;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item .photo{
        width: 35px !important;
        height: 35px !important;
    }*/

    .dot{
        display: inline-block;
        vertical-align: middle;
        width: 6px;
        height: 6px;
        margin: 0 0 6px;
        -webkit-border-radius: 50%;
        border-radius: 50%;
        background: #fa424a;
        position: relative;
        top: 2px;
    }
</style>


<div class="tbl form-section" style="margin-bottom: 15px;">
    <div class="tbl-row" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
        <div class="tbl-cell tbl-cell-id left text-center" style="width: 10%;">
            <i class="fa fa-ticket" style="background: #dbe4ea; padding: 7px; border-radius: 50%; color: #ff7f00; font-size: 13px;"></i>
            
        </div>
        <div class="tbl-cell">
            <div class="box-typical py-3 px-2" style="margin: 10px 0px; border:0px; @if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
                <div class="tbl details">
                    <div class="tbl-row">
                        <div class="tbl-cell">
                            <div class="exp-timeline-status">
                                {{-- @if($notification->read_at == null)
                                <div class="dot"></div>
                                @endif --}}
                               <a href="{{url('/admin/tasks/')}}" onclick="markAdminTaskAsRead('{{$notification->id}}');" class="file_no"> 
                                    
                                     @if($notification['data']['action_type'] =='Create')
                                       {{-- @php
                                            $responsive_person =model('TaskRelatedApplyuser')::where('applyuser_task_id',$notification['data']['apply_task']['id'])->where('type',2)->get();  
                                       @endphp
                                       @if(count($responsive_person)>0)
                                        <b>A new task created for 
                                        @foreach($responsive_person as  $responsive)  
                                            @php
                                                $responsive_name =model('Applyuser')::where('id',$responsive->applyuser_id)->select('name')->first();
                                            @endphp 

                                         {{ $responsive_name['name'] }} 

                                          @if(!$loop->last)
                                            ,
                                          @endif

                                        @endforeach

                                        by {{ $notification['data']['addedBy']['name'] }}</b>
                                       @endif --}}
                                       <b>A new task created by {{ $notification['data']['addedBy']['name'] }}</b>
                                    @endif 
                                    @if($notification['data']['action_type'] =='Start')
                                        <b> {{ $notification['data']['addedBy']['name'] }} started working on the task.</b>
                                    @endif 

                                    @if($notification['data']['action_type'] =='Finish')
                                        <b>{{ $notification['data']['addedBy']['name'] }} has finished working on the task. </b>
                                    @endif

                                    @if($notification['data']['action_type'] =='Comment')
                                        <b> {{ $notification['data']['addedBy']['name'] }} provided a comment on the task.</b>
                                    @endif 
                                </a> <br> 
                                {{-- <small><b>{{$notification['data']['ticket']['title']}}</b>  Deadline {{date('d M Y',strtotime($notification['data']['task']['created_at']))}}.</small> --}}
                            </div>
                        </div>
                    </div>
                    <div class="tbl-row">
                        <div class="tbl-cell">
                            <div class="color-blue-grey-lighter"> 
                                {{$notification->created_at->diffForHumans()}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function markAdminTaskAsRead(id) {
         $.post('{{url('')}}/admin/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }
</script>