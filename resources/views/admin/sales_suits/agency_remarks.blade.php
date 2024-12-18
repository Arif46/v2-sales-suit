{{-- {!!Form::open(array('route'=>'enrollment_remarks','method'=>'POST'))!!} --}}
<div class="box-typical">
   {{--  <input type="hidden" name="lead_id" value="{{@$lead->id}}">
    <input type="hidden" name="enrollment_id" value="{{@$enrollment->id}}"> --}}
    <textarea rows="4" class="form-control write-something" id="enroll_remarks" name="remarks" placeholder="Remarks..." required=""></textarea>
    <div class="box-typical-footer">
        <div class="tbl" style="background: none;">
            <div class="tbl-row">
                <div class="tbl-cell" style="border:none;padding: 0px">
                    <div class="checkbox" style="color: #7a7a7a; cursor: pointer;" id="en_remarks">
                        <input type="checkbox" id="enroll_pin" name="pin_remarks" class="hidden" value="off">
                        <i class="fa fa-thumb-tack fa-rotate-45" id="enroll_pin_icon" style="padding:0px 5px;"></i>
                        Pin this remarks
                    </div>
                    
                </div>
                <div class="tbl-cell" style="border:none;padding: 0px;width: 20%; text-align: right;">
                    {{-- <button type="reset" class="btn btn-sm btn-danger">Clear</button> --}}
                    <button type="reset" class="btn btn-secondary btn-sm mr-2 cancel_btn_new" style="padding: 1px 12px !important; height: 24px; color: #fff !important;">Clear</button>
                    <button type="submit" class="btn btn-sm addBtn">Save</button>
                </div>

            </div>
        </div>
    </div>

</div>
{{-- {!! Form::close() !!} --}}<!--.box-typical-->

{{-- <div class="box-typical">
    <button id="btn_show_quick_remarks" class="btn btn-sm btn-info m-2">
        Add from quick remarks
    </button>
    <div id="agent_quick_remarks">
        <table class="table table-bordered table-xs">            
        @foreach($agent_quick_remarks as $row)
            <tr>
                <td>{{ $row->remarks }}</td>
                <td>
                   <div class="pretty p-switch p-fill">
                        <input class="check_quick_remarks" type="radio" value="{{ $row->remarks }}" name="check_quick_remarks"/>
                        <div class="state p-success">
                            <label></label>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
        </table>
    </div>
</div> --}}

{{-- <div class="box-typical" style="padding: 8px 10px 10px 10px;">
    <span class="box_title">Quick remarks</span>
    <div class="mt-2">
        @if(count($agent_quick_remarks) > 0) 
        <table class="table table-bordered table-xs" style="padding: 5px 10px; font-size: 12px;">          
        @foreach($agent_quick_remarks as $row)
            <tr>
                <td>{{ $row->remarks }}</td>
                <td>
                   <div class="pretty p-switch p-fill">
                        <input class="check_quick_remarks" type="radio" value="{{ $row->remarks }}" name="check_quick_remarks"/>
                        <div class="state p-success">
                            <label></label>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
        </table>
        @else
        <span class="text-danger" style="font-size: 12px">Your saved quick remarks shall appear here</span>
        @endif
    </div>
</div> --}}

<script type="text/javascript">
$(function(){

    $('#agent_quick_remarks').hide();

    $('#btn_show_quick_remarks').on('click', function(){
        $('#agent_quick_remarks').toggle();
    });

    $('#en_remarks').on('click', function(){
        var check = $('#enroll_pin').val();
        if(check == 'on'){
            $('#enroll_pin').attr('checked',false);
            $('#enroll_pin').val('off');
            $('#enroll_pin_icon').addClass('fa-rotate-45');
        }else{
            $('#enroll_pin').attr('checked',true);
            $('#enroll_pin').val('on');
            $('#enroll_pin_icon').removeClass('fa-rotate-45');
        }
        
    });

    $('.check_quick_remarks').on('change', function(){

        var checked=$(this).prop("checked");
        var remarks=$(this).val();

        if(checked){
            $('#enroll_remarks').val(remarks);
        }else{
            $('#enroll_remarks').val('');
        }

    })

});
</script>