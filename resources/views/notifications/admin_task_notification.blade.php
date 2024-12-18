<style type="text/css">
    .file_no{
        border-bottom: none !important;
        color: #4c4c4c !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }.file_no:hover{
        border-bottom: none !important;
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        /*background: #dbe4ea !important;*/
        /*background: aliceblue !important;*/
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item .dot{
        display: none;
    }

    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        padding: 8px 15px 8px 50px !important;
        border-bottom: .5px dashed #e3e8ec;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item .photo{
        width: 35px !important;
        height: 35px !important;
    }
</style>

<div class="notif_item_card" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
    <div class="dropdown-menu-notif-item" onclick="">
        <div style="display: flex;width: 100%;">
            <div style="width: 15%;align-self: center;">
                <div class="photo">
                    <i class="fa fa-tasks" style="background: #dbe4ea !important; padding: 5px; border-radius: 50%; {{--border: 1.5px solid #2e58a6; box-shadow: inset 0 0 3px #2e58a6;--}} color: #2e58a6 !important;"></i>
                </div>
            </div>
            <div style="width: 85%;">
                {{--@if($notification->read_at == null)
                <div class="dot"></div>
                @endif--}}
                
                <a href="{{url('/admin/tasks/')}}" onclick="markAsTaskRead('{{$notification->id}}');" class="file_no">
                    @if($notification['data']['action_type'] =='Create')
                      {{--  @php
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
                    
                </a><br>
                <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function markAsTaskRead(id) {
         $.post('{{url('')}}/admin/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }
</script>