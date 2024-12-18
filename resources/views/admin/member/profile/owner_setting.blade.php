<style type="text/css">
    .content_part .title{
        font-size: 12px; 
        font-weight: 600; 
        color: rgb(98, 95, 139);
    }
    .content_part .card{
        background: #f0f5f6;
        min-height: 250px;
        padding: 10px;
        border-radius: 5px;
    }
    .content_part .col-md-6{
        padding: 0 2px;
    }

    .delete_btn{
        position: absolute;
        top: 9px;
        right: 4px;
        padding: 1px 4px;
        border-radius: 50%;
    }
    .part_body dl dd{
        font-weight: 500;
        color: black;
        font-size: 12px;
    }
    .part_body{
        margin-top: 15px;
    }
    .swraper.light{
        float: right;
        line-height: 15px !important;
    }
    .part_body ul li{
        width: 100%;
        display: inline-block;
        font-size: 12px; 
    }
    .swraper.light .stoggler .sblob{
        width: 10px !important;
        height: 10px !important;
    }
    .delete_btn_text{
        position: absolute;
        top: 10px;
        right: 27px;
        padding: 1px 4px;
        border-radius: 50%;
        font-size: 13px;
        font-weight: 600;
        color: #fa424a;
    }
    .part_body dl dd{
        font-size: 12px;
        color: rgb(166, 168, 170);
    }
    .part_body dl dt{
        font-size: 12px;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .part_body{
        margin-top: 15px;
        height: 274px;
    }
    .content_part{
        padding-bottom: 0 !important;
    }
</style>
<div class="row py-3 content_part" style="position: relative;">
    <div class="col-md-12 pl-1">
        <h3 style="font-size: 13px; font-weight: bold; margin-bottom: 10px; color: rgb(98, 95, 139);">Owner and Settings Information</h3>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="title"><i class="fa fa-user mr-2"></i>Ownership Information</div>
            <div class="part_body">
                <dl>
                    <dd>Name</dd>
                    <dt>{{ $director->name }}</dt>
                    <dd>Contact</dd>
                    <dt>
                        @if(@$director_contacts->contact_country->calling_code ||  @$director_contacts->contact)
                        + {{ @$director_contacts->contact_country->calling_code }} {{ @$director_contacts->contact}} 
                        @endif
                    </dt>
                    <dd>Registered e-mail</dd>
                    <dt>{{ @$director->email }}</dt>
                </dl>
                <dl>
                    <dd>Address</dd>
                    <dt>{{ @$company_details->address }}</dt>
                </dl>
                <dl style="margin-top: 30px;">
                    <dd>Company Staff Size</dd>
                    <dt>{{ @$company_details->company_size }}</dt>
                </dl>
                <dl>
                    <input type="hidden" class="pref_hidden_value" value="{{$company_details->apply_preference_status}}">
                    <dd>Preference</dd>
                    <dt>
                        <input type="radio" @if($company_details->apply_preference_status == 1) checked="checked" @endif class="change_preference" id="pref_1" name="preference" value="1">CRM 
                        <input type="radio" @if($company_details->apply_preference_status == 2) checked="checked" @endif class="change_preference" id="pref_2" name="preference" value="2" style="margin-left: 5px;">Apply
                        <input type="radio" @if($company_details->apply_preference_status == 3) checked="checked" @endif class="change_preference" id="pref_3" name="preference" value="3" style="margin-left: 5px;">Both
                    </dt>
                </dl>
            </div>
            {{-- <table class="table table-bordered table-striped" id="tab_tbl">
                <thead>
                    <tr>
                        <th class="text-center">SL</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Designation</th>
                        <th>Verification</th>
                       
                    </tr>
                </thead>
                <tbody>
                    
                    <tr>
                        <td class="text-center">1</td>
                        <td>
                            {{ $director->name }}
                         <td> 
                            {{ $director->email }}
                        </td>
                        <td>
                             + {{ @$director_contacts->contact_country->calling_code }} {{ $director_contacts->contact}}
                        </td>
                        <td>  {{ @$director->agent_info->designation }}</td>
                        <td>
                            @if($director->verified)            
                            <span class="badge badge-success" title="{{ $director->id }}">Email Verified</span>
                            @else
                            <span id="verify_email" class="badge badge-warning hand" data-agent-id="{{ $director->id }}">Please!, Verify Email</span>
                            @endif
                        </td>
                        
                    </tr>
                    
                </tbody>
            </table> --}}
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="title"><i class="fa fa-cog mr-2"></i>Settings</div>
            <div class="part_body" style="height: auto;">
                <ul>
                    <li>This subscriber was book demo to sign up

                    <div class="pretty p-switch p-fill p-toggle float-right">
                        <input class="subscriber_settings" type="checkbox" name="has_demo" @if($company_details->has_demo) checked="checked" @endif/>
                        <div class="state p-success p-on">
                            <label>Yes</label>
                        </div>
                        <div class="state p-off">
                            <label>No</label>
                        </div>
                    </div>

                    </li>
                    <li>This subscriber was attended training session
                    <div class="pretty p-switch p-fill p-toggle float-right">
                        <input class="subscriber_settings" type="checkbox" name="has_training" @if($company_details->has_training) checked="checked" @endif/>
                        <div class="state p-success p-on">
                            <label>Yes</label>
                        </div>
                        <div class="state p-off">
                            <label>No</label>
                        </div>
                    </div>
                    </li>
                    <li class="mt-1 mb-1">
                        Subscriber Rating
                        <div class="subscriber_rating float-right"></div>
                    </li>
                    @if(auth_user('admin')->type !=2)
                    <li>Marketing Newsletters
                    <div class="pretty p-switch p-fill p-toggle float-right">
                        <input class="subscriber_settings" type="checkbox" name="not_specified"/>
                        <div class="state p-success p-on">
                            <label>Yes</label>
                        </div>
                        <div class="state p-off">
                            <label>No</label>
                        </div>
                    </div>
                    </li>
                    <li>SAMS Apply Newsletters
                    <div class="pretty p-switch p-fill p-toggle float-right">
                        <input class="subscriber_settings" type="checkbox" name="not_specified"/>
                        <div class="state p-success p-on">
                            <label>Yes</label>
                        </div>
                        <div class="state p-off">
                            <label>No</label>
                        </div>
                    </div>
                    </li>
                    <li>SAMS Event Notifications
                    <div class="pretty p-switch p-fill p-toggle float-right">
                        <input class="subscriber_settings" type="checkbox" name="not_specified"/>
                        <div class="state p-success p-on">
                            <label>Yes</label>
                        </div>
                        <div class="state p-off">
                            <label>No</label>
                        </div>
                    </div>
                    </li>
                    <li>SAMS Apply-Webnair and Training Notifications
                    <div class="pretty p-switch p-fill p-toggle float-right">
                        <input class="subscriber_settings" type="checkbox" name="not_specified"/>
                        <div class="state p-success p-on">
                            <label>Yes</label>
                        </div>
                        <div class="state p-off">
                            <label>No</label>
                        </div>
                    </div>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        @if($agreement)
        @if(admin_permission('admin_pref_edit',Auth::guard('admin')->user()))
        <form action="{{url('admin/change-agreement')}}" method="POST">
            {!! csrf_field() !!}
            <input type="hidden" name="id" value="{{$agreement->id}}">
            <table class="table table-bordered">
                <tr>
                    <th>Agent OTP</th>
                    <th>Agent OTP Exp. Date</th>
                    <th>Apply OTP</th>
                    <th>Apply OTP Exp. Date</th>
                    <th>Franchise OTP</th>
                    <th>Franchise OTP Exp. Date</th>
                </tr>
                <tr>
                    <td>{{$agreement->agent_otp}}</td>
                    <td>
                        <input type="text" class="form-control date" name="agent_exp_date" required="" value="{{$agreement->agent_otp_exp_date}}">
                    </td>
                    <td>{{$agreement->apply_otp}}</td>
                    <td>
                        <input type="text" class="form-control date" name="apply_exp_date" required="" value="{{$agreement->apply_otp_exp_date}}">
                    </td>
                    <td>{{$agreement->franchise_otp}}</td>
                    <td>
                        <input type="text" class="form-control date" name="franchise_exp_date" required="" value="{{$agreement->franchise_otp_exp_date}}">
                    </td>
                </tr>
            </table>
            <button class="btn btn-success btn-xs pull-right" type="submit">Change</button>
        </form>
        @endif
        @endif
    </div>

    @if(auth_user('admin')->type==1)
    {!! Form::model($company_details, ['method' => 'delete', 'route' => ['admin.member_delete', $company_details->id], 'class' =>'dropdown-item form-delete']) !!}
    {!! Form::hidden('id', $company_details->id) !!}
    <span class="delete_btn_text">Delete this account</span>
    <button class="btn btn-danger delete_btn" data-toggle="tooltip" data-original-title="Delete this account">
        <span class="fa fa-trash delete"></span>
    </button>
    {!! Form::close() !!}
      @endif
</div>

@if ($message = Session::get('success'))
    <script type="text/javascript">  
         $(document).ready(function(){
          var msg = "{{ $message }}";
          notify('success',msg);
        });  
      
    </script>
@endif

<script type="text/javascript">
    $(document).ready(function(){
        // $('.select2').select2();

        $(".date").flatpickr({
            'dateFormat': 'Y-m-d',
            // 'minDate': 'today'
        });
    });
    
    $('.change_preference').on('click', function(){

        var form_data={
          _token: "{{ csrf_token() }}",
          company_id: {{ $company_details->id }},
          value: $(this).val()
        };
        var checked_value = $(this).val();

        swal({
          title: "Are you sure?",
          text: "You preference will be changed!",
          type: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-info",
          confirmButtonText: "Yes",
          cancelButtonText: "No",
          closeOnConfirm: true,
          closeOnCancel: true
        }, function(isConfirm){

            if(isConfirm){

                $.post("{{ route('admin.ajax-post', ['name'=>'change_preference']) }}", form_data).done(function(res){

                    var msg = res.msg;
                    notify('success',msg);
                    // alert(checked_value);
                    $('.pref_hidden_value').val(checked_value);
                  
                }).fail(function(error){

                    notify('error', 'Somethings went wrong.');

                });

            }
            else{
                var current_value = $('.pref_hidden_value').val();
                // alert(current_value);
                $('#pref_'+current_value).click();
            }

        });     

    });
</script>


