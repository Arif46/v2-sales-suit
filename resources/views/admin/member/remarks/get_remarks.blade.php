<style type="text/css">
  #ss .swraper{
    line-height: 17px !important;
  }
  #ss .sblob{
    width: 12px !important;
    height: 12px !important;
  }
  #ss .slabel-off{
      font-size: smaller !important;
    }
  #ss .slabel-on{
    font-size: smaller !important;
  }
  .dataTables_info{
    display: none;
  }
  .dataTables_paginate{
    display: none;
  }
  #LeadRemarksDatas{
    border: 1px solid whitesmoke !important;
  }
  #LeadRemarksDatas_filter{
    margin: 5px !important;
  }
  #LeadRemarksDatas_wrapper{
    margin-top: -5px !important;
  }
  div.dataTables_wrapper div.dataTables_filter label {
    text-align: right;
  }
  .cursor-pointer{
    cursor: pointer;
  }

  .remark_row{
    display: flex;
    width: 100%;
  }
  .remark_row .left{
    width: 87%;
  }
  .remark_row .right{
    width: 13%;
    padding-top: 4.5px;
    text-align: right;
  }
</style>
{!!Form::open(array('route'=>'admin.admin_member_remarks_store','method'=>'POST'))!!}
<div class="remark_row">
  <div class="left">
    <input type="hidden" name="company_id" value="{{ $company_details->id }}">
    <textarea rows="2" class="form-control write-something" id="remarks" name="remarks" placeholder="Write a Remark..." required="" style="min-height: 25px; border: 1px solid #f2f3f5;line-height: .8;
    padding: 12px 10px 0px !important;
"></textarea>
  </div>
  <div class="right">
    <button type="reset" class="btn btn-secondary btn-sm mr-2">Clear</button>
    <button type="submit" class="btn btn-primary btn-sm">Save</button>
    {{-- <div class="row">
      <div class="col-lg-6 pr-0">
        <div class="checkbox" id="ss" style="color: #7a7a7a; cursor: pointer;margin-bottom: 0px;margin-top: 2px;">
          <input type="checkbox" id="check-agent" name="pin_remarks" value="on">
        </div>
      </div>
      <div class="col-lg-6 pt-1">
        <button type="reset" class="btn btn-secondary btn-sm mr-2">Clear</button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </div> --}}
  </div>
</div>
{!! Form::close() !!} 
<section>
  <div class="col pt-3">
    <div class="row">
      <div class="col-lg-12 px-0">
        {{-- <div class="card">
          {!!Form::open(array('route'=>'admin_member_remarks_store','method'=>'POST'))!!}
            <input type="hidden" name="company_id" value="{{ $company_details->id }}">
            <textarea rows="2" class="form-control write-something" id="remarks" name="remarks" placeholder="Write a Remark..." required="" style="min-height: 80px; border: 1px solid #f2f3f5;"></textarea>
            <div class="box-typical-footer mt-2">
              <div class="tbl">
                <div class="tbl-row">
                  <div class="tbl-cell">
                    <span>
                      <div class="checkbox" id="ss" style="color: #7a7a7a; cursor: pointer;margin-bottom: 0px;margin-top: 2px;">
                       Pin Remarks ? <input type="checkbox" id="check-agent" name="pin_remarks" value="on">
                      </div>
                    </span>
                  </div>
                  <div class="tbl-cell tbl-cell-action text-right mt-1">
                    <button type="reset" class="btn btn-secondary btn-sm mr-2">Clear</button>
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                  </div>
                </div>
              </div>
            </div>
          
          {!! Form::close() !!} 
        </div> --}}
        <div class="custom_blue_scroll mt-3">
          
        </div>
      </div>
    </div>
  </div>
</section>

<script type="text/javascript">
  $(document).ready(function () {
    get_remarks();
    $("input[name='pin_remarks']").rcSwitcher({
        onText: 'YES',
        offText: 'NO'
    });
  });

  function get_remarks(){
    $('.custom_blue_scroll').load('{{ url('/') }}'+'/admin/members/get_remarks/'+'{{ $company_details->id }}');
  }
    
</script>
