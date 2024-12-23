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
    <div class="col-md-12 pl-1 ml-3">
        <h3 style="font-size: 13px; font-weight: bold; margin-bottom: 10px; color: rgb(98, 95, 139);">Commission</h3>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div>
                <div class="col-md-12 text-right">
                    <button type="submit" class="btn btn-primary btn-sm open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'admin_add_agreements', 'company_id'=>$company_details->id]) }}" data-title="Add Agreement"> <i class="fa fa-plus"></i> Add</button>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-sm table-bordered full-width mt-3" style="font-size: 12px; color: rgb(98, 95, 139);">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="15%">Start Date</th>
                                    <th width="15%">End Date</th>
                                    <th width="10%">Tier</th>
                                    <th class="text-center" width="10%">File</th>
                                    <th width="10%">Added By</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($company_details->company_agreements)>0)
                                @foreach($company_details->company_agreements as $key => $ca_row)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{ date('d M Y', strtotime($ca_row->start_date))}}</td>
                                    <td>{{ date('d M Y', strtotime($ca_row->end_date))}}</td>
                                    <td>{{$ca_row->tier}}</td>
                                    <td class="text-center">
                                        @if(empty($ca_row->aws_media_id))
                                            N/A
                                        @else
                                            <a style="font-size: 16px;border:none;" href="{{ route('admin.download-media', ['id'=>$ca_row->aws_media_id, 'suffix'=>\Illuminate\Support\Str::slug($ca_row->start_date)]) }}" class="download_btn"> 
                                            <span class="fa fa-download"></span>
                                            </a>
                                        @endif
                                    </td>
                                    <td>{{$ca_row->added_data->name}}</td>
                                    <td>
                                      <div class="tabledit-toolbar btn-toolbar" style="text-align: left;">
                                        <div class="btn-group btn-group-sm" style="float: none;">
                                            <span class="tabledit-edit-button btn btn-sm btn-default open_modal_page" data-title="Edit Agreement" data-url="{{ route('admin.modal-get', ['name'=>'admin_edit_agreements', 'agreement_id'=>$ca_row->id]) }}" style="float: none;" data-toggle="tooltip" title="" data-original-title="Edit">
                                                <span class="fa fa-pencil"></span>
                                            </span>
                                            <span class="tabledit-delete-button btn btn-sm btn-default open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'admin_delete_agreements', 'agreement_id'=>$ca_row->id]) }}" data-title="Delete Agreement" style="float: none;">
                                                <span class="fa fa-trash delete"></span>
                                            </span>
                                        </div>
                                       </div> 
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                          </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

     <div class="col-md-6">
        <div class="card">
            {{-- <div class="title"><i class="fa fa-cog mr-2"></i></div> --}}
            <div class="part_body" style="height: auto;">
                <ul>
                    <li> <i class="fa fa-cog mr-2"></i> SAMS Apply

                    <div class="pretty p-switch p-fill p-toggle" style="margin-left: 100px;">
                        <input class="apply_preference_status" @if($company_details->has_sams_apply ==1) checked="checked" @endif type="checkbox" name="apply_preference" />
                        <div class="state p-success p-on">
                            <label>Yes</label> 
                        </div>
                        <div class="state p-off">
                            <label>No</label>
                        </div>
                    </div>

                    </li> 


                    <li> 
                        <div class="hand tooltips open_modal_page mt-3" title="Franchise" data-title="Assign Franchise" data-url="{{ route('open.modal-page', ['name'=>'assign_franchise_to_company', 'company_id'=>$company_details->id]) }}">
                            @if($company_details->franchise_id)
                            <i class="fa fa-flag" aria-hidden="true"></i>
                            Franchise : <span>{{ $company_details->franchise->name }}</span>
                            @else
                            Franchise : <i class="fa fa-flag-o" aria-hidden="true"></i>
                            @endif
                        </div>
                        @if(@$company_details->franchise_id)
                        <i class="fa fa-times-circle-o remove_franchise" aria-hidden="true" data-link="{{ url('admin/remove_franchise/'.$company_details->id)}}"></i>
                        @endif
                    </li>

                </ul> 
            </div> 
        </div>
    </div>
</div>

<script type="text/javascript">
    $(function(){
          $('[data-toggle="tooltip"]').tooltip();

    });

    $('.remove_franchise').click(function (e) {
          e.preventDefault();
          var link = $(this).data('link');
          var msg_success = 'Removed Successfully!';
          var msg_error = 'Something went wrong!';
          swal({
              title: "Are you sure?",
              text: "Want to remove franchise!",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn-danger",
              confirmButtonText: "Yes, remove!",
              cancelButtonText: "No, cancel!",
              closeOnConfirm: true,
              closeOnCancel: true
          }, function(isConfirm){

              if(isConfirm){
                  $.ajax({
                      url:link,
                      success: function(data){
                         notify('success',msg_success);
                         location.reload();
                      },
                      error: function (data) {
                          notify('error',msg_error);
                      }
                  });
              }

          });
    }); 
</script>


