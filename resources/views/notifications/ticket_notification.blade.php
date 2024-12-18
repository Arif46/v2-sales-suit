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

<div class="notif_item_card" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
    <div class="dropdown-menu-notif-item" onclick="">
        <div style="display: flex;width: 100%;">
            <div style="width: 15%;align-self: center;">
                <div class="photo">
                    <i class="fa fa-ticket" style="background: #dbe4ea; padding: 7px; border-radius: 50%; color: #ff7f00; font-size: 13px;"></i>
                </div>
            </div>
            <div style="width: 85%;">
                {{--@if($notification->read_at == null)
                <div class="dot"></div>
                @endif--}}  

                <a href="{{url('/admin/manage-tickets/ticket-details',$notification['data']['ticket']['id'])}}" onclick="markTokenAsRead('{{$notification->id}}');" class="file_no">

                @if($notification['data']['action_type'] =='Open' && $notification['data']['ticket']['creator_franchise_id'] !='')
                    @php 
                       $company_name = model('Company')::where('id',$notification['data']['ticket']['company_id'])->select('name')->first();
                    @endphp
                    @if($company_name)
                    
                     <b>{{ $notification['data']['addedBy']['name'] }}</b> created this token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif

                     </b> for  <b> {{ $company_name['name'] }}</b> 
                    @endif
                {{-- @endif --}} 

                @elseif($notification['data']['action_type'] =='Open')
                    @php 
                       $company_name = model('Company')::where('id',$notification['data']['ticket']['company_id'])->select('name')->first();
                    @endphp
                    @if($company_name)
                    <b>{{ $notification['data']['addedBy']['name'] }}</b> from
                    <b>  <span>{{ $company_name['name'] }}</b> has been created this token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif

                    </b>
                    @else
                     <b>{{ $notification['data']['addedBy']['name'] }}</b> has been created this token #<b>
                         
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif
                     </b>
                    @endif
                @endif 

                @if($notification['data']['action_type'] =='Assigned')   

                    <b>{{ $notification['data']['addedBy']['name'] }}</b> assigned you a token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif
                    </b>
                @endif 
               
                @if($notification['data']['action_type'] =='Start') 

                    <b>{{ $notification['data']['addedBy']['name'] }}</b> started token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif
                    </b>
                @endif

                @if($notification['data']['action_type'] =='Finish')  

                    <b>{{ $notification['data']['addedBy']['name'] }}</b> fixed token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif
                    </b>
                @endif

                @if($notification['data']['action_type'] =='Close') 
                    <b>{{ $notification['data']['addedBy']['name'] }}</b> closed token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif
                    </b>
                @endif

                @if($notification['data']['action_type']=="Reopen") 
                      
                    <b>{{ $notification['data']['addedBy']['name'] }}</b> reopened token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif
                    </b>
                @endif 

                @if($notification['data']['action_type']=="Comment") 
                    <b>{{ $notification['data']['addedBy']['name'] }}</b> commented on token #<b>
                        @if($notification['data']['ticket']['creator_agent_id'] !=NULL)
                            {{'C'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_applyuser_id'] !=NULL)
                            {{'A'}}{{$notification['data']['ticket']['ticket_number']}}
                        @elseif($notification['data']['ticket']['creator_franchise_id'] !=NULL)
                            {{'F'}}{{$notification['data']['ticket']['ticket_number']}} 
                        @endif
                    </b>
                @endif  
            </a><br> 
            
                <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript"> 
    function markTokenAsRead(id) {
         $.post('{{url('')}}/admin/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }
</script>