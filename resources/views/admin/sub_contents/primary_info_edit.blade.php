
   @if($sales_details->main_contact_person || $sales_details->designation || $sales_details->phone)
    <form method="POST" action="{{route('admin.ajax-post', ['name'=>'only_primary_info_edit'])}}" class="form_primary_info_add">  

    <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
    <input type="hidden" name="id" value="{{$sales_details->id}}">
        <div class="form_part">
            <div class="form-group form_group_bb">
                <label class="form_label">Name</label>
                <input type="text" name="main_contact_person" class="form-control form_control_bb" value="{{ $sales_details->main_contact_person }}">
                <div class="border_bb"></div>
            </div>
            <div class="form-group form_group_bb">
                <label class="form_label">Designation</label>
                <input type="text" name="designation" class="form-control form_control_bb" value="{{ $sales_details->designation }}">
                <div class="border_bb"></div>
            </div>
            <div class="form-group form_group_bb">
                <label class="form_label">Phone Number</label>
              {{--  <input type="text" name="phone" class="form-control form_control_bb" value="{{ $sales_details->phone }}"> --}}
                <select name="phone_country_id" class="form-control form-control-sm" >
                    <option disabled="" selected="" value="">Choose one..</option>
                    @foreach($nationalities as $row)
                        <option value="{{ $row->id }}" @if($row->id==$sales_details->phone_country_id) selected @endif>{{$row->name}} +({{$row->calling_code}})</option>
                    @endforeach
                </select> 
                <div class="border_bb"></div>
            </div>

             <div class="form-group form_group_bb">
                <input type="text" class="form-control" name="phone"  value="{{$sales_details->phone}}">
                <div class="border_bb"></div>
            </div>

            <div class="form-group form_group_bb">
                <label class="form_label">Email</label>
               <input type="text" name="email" class="form-control form_control_bb" value="{{ $sales_details->email }}">
                <div class="border_bb"></div>
            </div>
            
            <div class="form-group text-right">
                <button class="btn cancel_button mr-1 btn-cancel">
                    Cancel
                </button>
               {{--  @if(agent_has_permission('lead_edit')) --}}
                <button type="submit" class="btn submit_button">
                    Save
                </button>
               {{--  @endif --}}
            </div>
        </div>
    </form>
    @else
        <dt><i class="fa fa-warning text-warning mr-1"></i> No Primary Information Found.<small class="personal_info_edit text-info ml-2" data-link="{{url('agent/leads/edit-pi/'.$sales_details->id)}}" style="cursor: pointer;">Add New</small></dt>
    @endif
    


<script type="text/javascript">
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();

        $(document).on('click', '.btn-cancel', function(){ 
            $('.load_primary_information').empty();
            fetch_sub_content('.load_primary_information' , "{{ route('admin.sub-content', ['name'=>'full_profile_primary_information', 'id'=>$sales_details->id]) }}");
        });

        $('.date').flatpickr({
            dateFormat: 'd M Y'
        });

        $('#marital_status').on('change', function(){
            var status=$('#marital_status').val();
            if(status=='Single'){
                $('.dependent').addClass('hidden');
                //$('#main_applicant').removeAttr('required');
                //$('#main_applicant').removeAttr('data-validation');
            }else{
                $('.dependent').removeClass('hidden');
                //$('#main_applicant').attr('required','');
                //$('#main_applicant').attr('data-validation','required');
            }
        });
     });

    $('.form_primary_info_add').on('submit', function(event){
        event.preventDefault();

        var self = $(this);
        ajax_form(self, function(){
            $('.load_primary_information').empty();
            fetch_sub_content('.load_primary_information' , "{{ route('admin.sub-content', ['name'=>'full_profile_primary_information', 'id'=>$sales_details->id]) }}");
        });
    });
</script>