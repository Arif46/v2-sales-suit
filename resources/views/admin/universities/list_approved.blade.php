@extends('admin.layouts.admin')

@section('content')
@push('css-head')
    {{-- <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">

    <!-- <style type="text/css">
        table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td{
            padding: 2px 10px;
        }

        .pagination{
            display: flex;
            margin: 20px 0px 10px;
        }
        .pagination li {
            padding: 3px 7px;
        }
        ul.pagination li {
            display: inline;
            font-size: 13px;
            font-weight: 600;
        }
        ul.pagination li.active{
            border-radius: unset;
            margin: unset;
            padding: 3px 11px;
            background: #00a8ff;
            color: #ffffff;
        }
        ul.pagination li a{
            color: black;
        }
        .btn_sales_agent {
            background-color: #2e1153 !important;
            border-width: 1px !important;
            border-color: #2e58a6 !important;
            color: #fff !important;
            border-radius: 30px !important;
            padding: 1px 12px !important;
            height: 25px;
        }
        .btn_sales_agent:hover {
            background-color: #fff !important;
            border:1px solid #2e58a6 !important;
            color: #2e58a6 !important;
        }
    </style> -->

    <style type="text/css">
        
        .disabled{
          pointer-events: none !important;
          cursor: not-allowed !important;.
          opacity: 0.6;
        }
  .enrollment_tab .tab-pane{
  height: 200px;
  }
  .custom-dropdown{
  width: 250px;
  padding: 10px;
  margin-top: 10px;
  }
  .modal-footer{
    display: none;
  }
 /* .modal-result{
    background: #fff;
    padding: 15px;
    border-radius: 3px;
  }*/
  .modal-title {
    border: none;
  }
  .form-control:disabled, .form-control[readonly] {
    background-color: #fff;
  }
  .new_enrollment{
    color: #00a8ff;
    cursor: pointer;
  }
  .new_enrollment:hover{
    color: #333;
   }
  .new_enrollment i{
    background: #00a8ff;
    color: #fff;
    padding: 4px 5px;
    border-radius: 40px;
  }
  .new_enrollment:hover i{
    color: #fff;
    background: #333;
   }
   .tabs-section-nav a.color_blue .nav-link-in i{
    color: #00a8ff;
   }
   .tabs-section-nav a.color_blue .nav-link-in small{
    color: #00a8ff;
   }
 .tabs-section-nav a .nav-link-in small{
  font-size: 10px !important;
  font-weight: 600;
}
.box-typical .box-typical-header .tbl-cell.tbl-cell-action-bordered{
  border:0px;
}

/*New Style*/
.remark_settings{
  color: #6eb3fd !important;
}

#pay_drop .show{
    position: absolute !important;
    transform: translate3d(0px, 40px, 0px) !important;
    top: -13px !important;
    left: -34px !important;
    will-change: transform !important;

}

#stages .complete_btn{
  padding: 0px 9px;
  font-size: 9px;
  background: #919fa9;
  cursor: auto;
}
#stages .list-group-item{
  padding: 0rem 0rem;
  border: none;
  margin: 2px;
}
#stages{
  background: #919fa9;
  border: 1px solid #6c7a86;
  padding: 2px 0;
}
#stages .complete_li{
  color: #e7e6e6;
  background: #919fa9;
  font-size: 10px;
  cursor: default;
}
#stages .incomplete_btn{
  padding: 0px 4px;
  font-size: 9px;
  background: #46c35f;
}
#stages .incomplete_li{
  background: #fff;
  font-size: 10px;
  border-radius: 40px;
  box-shadow: 5px 5px 4px -4px #888888;
  cursor: pointer;
}
#stages .btn.btn-inline{
  margin-top: 6px !important;
  margin-bottom: 6px !important;
}

.select2-container--arrow .select2-selection--single .select2-selection__rendered, .select2-container--default .select2-selection--single .select2-selection__rendered, .select2-container--white .select2-selection--single .select2-selection__rendered{
    font-size: .8rem;
    line-height: 1.9;
    color: #9a9d9e;
}
.select2-results__option[aria-selected] {
    font-size: 12px !important;
}

#add_new_btn_hover:hover{
  background: #95d4ed !important;
}
#tabAdmissionPref .fa-warning{
  color: #ffc107 !important;
}
#tabsEducation .fa-warning{
  color: #ffc107 !important;
}
#tabsEngReq .fa-warning{
  color: #ffc107 !important;
}
#tabsWork .fa-warning{
  color: #ffc107 !important;
}
#tabsReference .fa-warning{
  color: #ffc107 !important;
}
#tabsDocuments .fa-warning{
  color: #ffc107 !important;
}
.box-typical .box-typical-header .tbl-cell.tbl-cell-action-bordered {
  padding: 0px;
}

.circle_edit:hover {
    color: #fff;
    background: skyblue;
    border: 1px solid skyblue;
}
.img_box{
  width: 100%;
}
.img_box img{
  margin-left: -12px; 
}
.img_box img:first-child{
  margin-left: 0px;
}
    .circle_img{
      width: 30px;
    border-radius: 40px;
    height: 29px;
}

#visa_up_down_btn{
    color: #7a898e;
    margin-top: 8px;
    cursor: pointer;
    border: 1px solid skyblue;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    padding: 3px 4px;
}
#pass_up_down_btn{
    color: #7a898e;
    margin-top: 8px;
    cursor: pointer;
    border: 1px solid skyblue;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    padding: 3.5px 3.5px;
}
#visa_up_down_btn:hover{
  background: skyblue;
  color: #fff;
}
#pass_up_down_btn:hover{
  background: skyblue;
  color: #fff;
}
#visa_ref_right_btn{
  display: inline-flex !important;
  position: absolute !important;
  top: 0 !important;
  right: 0 !important;
  }


/*New Style*/
.app-content{
  padding: 6px !important;
  margin-bottom: 15px;
  width: 99% !important;
}

.select2-selection__rendered{
    border: solid 1px rgba(197, 214, 222, .7) !important;
}
.box-white{
    margin-bottom: 0 !important;
}

.tab-pane{
    background: #fff;
}

.page-content{
  padding-top: 78px;
}

.convert_btn{
  cursor: default;
  font-size: 14px;
  font-weight: 400;
  margin-left: -13px;
}
.convert_btn:hover{
  background: #46c35f;
  border-color: #46c35f;
}

.tabs-section-nav a.color_blue .nav-link-in small, .tabs-section-nav a.color_blue .nav-link-in .fa, .tabs-section-nav a.color_blue .nav-link-in .font-icon{
  color: #625f8b;
}
.remarks-tab .nav-item .nav-link.active .nav-link-in small, .remarks-tab .nav-item .nav-link.active .nav-link-in i{
  color: #ff7f00 !important;
}

.tab_title{
  font-size: 13px;
  font-weight: 600;
  color: rgb(98, 95, 139);
  border-bottom: none;
}
.newTitleBtn {
  background-color: #2e58a6 !important;
  border-width: 1px !important;
  border-color: #2e58a6 !important;
  color: #fff !important;
  border-radius: 30px !important;
  padding: 0 12px !important;
  height: 23px !important;
}
.newTitleBtn:hover {
  background-color: #fff !important;
  border-color: #2e58a6 !important;
  color: #2e58a6 !important;
}

.tabs-section-nav.tabs-section-nav-left .nav-link, .tabs-section-nav.tabs-section-nav-left .nav-link-in{
  border-radius: 5px;
}



.top_capsule {
  background: #f6f8fa;
  border-radius: 20px ;
  border: 2px solid black;
  display: flex;
  width: fit-content;
  border-color: #ff7f00 #b7b4d4 #b7b4d4 #ff7f00;
  font-size: 11px;
}

.top_capsule div {
  border-radius: 20px;
  padding: 3px 15px;
}
.top_capsule div:first-child {
  padding-right: 0;
}
.top_capsule .right strong{
  color: rgb(253 137 22);
}
.capsule_info_part{
  top: -15px;
  position: relative;
  display: flex;
  float: right;
}

.top_info_single_part {
  display: flex;
  background: #ffffff;
  width: 150px;
  padding: 0;
  border-left: 5px solid #c29b5a;
  font-size: 13px;
  letter-spacing: 0.3px;
  position: relative;
  border-radius: 4px;
}
.top_info_single_part div{
  padding: 3px 10px;
}
.top_info_part{
  display: flex;
  float: right;
}

.drop_toggle_hide .dropdown-toggle:after{
    display: none !important;
  } 

    .btn_sales_agent {
        background-color: #2e1153 !important;
        border-width: 1px !important;
        border-color: #2e58a6 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }
    .btn_sales_agent:hover {
        background-color: #fff !important;
        border-color: #2e58a6 !important;
        color: #2e58a6 !important;
    }

    .btn_sales_import {
        background-color: #505d25 !important;
        border-width: 1px !important;
        border-color: #505d25 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }
    .btn_sales_import:hover {
        background-color: #fff !important;
        border-color: #505d25 !important;
        color: #505d25 !important;
    }

    .form-control {
        border: solid 1px rgba(197, 214, 222, .7);
        -webkit-box-shadow: none;
        box-shadow: none;
        font-size: 1rem;
        color: #343434!important;
    }

    .box-typical.box-typical-padding {
      padding: 20px 15px;
    }

    .btn_search {
        background-color: #00a1f3 !important;
        border-width: 1px !important;
        border-color: #00a1f3 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 28px;
    }
    .btn_search:hover {
        background-color: #fff !important;
        border-color: #00a1f3 !important;
        color: #00a1f3 !important;
    }

    .btn-reset {
        background-color: #f29824 !important;
        border-width: 1px !important;
        border-color: #f29824 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        /* height: 28px; */
    }
     
    .list_table .round_btn_groups {
        display: flex;
        justify-content: center;
    }
    .list_table .round_btn_groups .action_dropdown {
        margin: 0 4px;
    }

    .pagination li {
        min-width: 20px;
        min-height: 20px;
        padding: 3px 10px;
        text-align: center;
        font-size: 14px;
        margin: 0 4px;
        background: #dedbf1;
    }
    .pagination li.active{
        background: #2e1153;
        color: #fff;
    }
    .pagination li:first-child, .pagination li:last-child{
        background: #f5f4fd;
    }
    .pagination{
        display: flex;
        margin: 20px 0 10px !important;
    }

    .table a {
        border-bottom: none !important;
    }

    .swraper.light .stoggler.on {
        background: #2e1153 !important;
    }

    </style>
@endpush

<div class="page-content" style="padding-right: 10px; padding-top: 95px;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <header class="section-header">
                    <div class="tbl">
                        <div class="tbl-row">
                            <div class="tbl-cell">
                                <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Approved University List</strong></h2>
                            </div>
                        
                            <div class="tbl-cell text-right">
                                <a href="{{ url('admin/universities/create') }}" class="btn btn-sm btn_sales_agent">
                                    Create new
                                </a>
                            </div> 
                        </div>
                    </div>
                </header>
            </div>
            <div class="col-12">
                <form action="{{ url()->current() }}" method="GET">
                    <div class="box-typical box-typical-padding">
                        <div class="form-row" style="font-size: 13px;">
                            <div class="form-group col-md-3">
                                <label for="country_id">Country</label>
                                <select name="country_id" id="country_id" class="form-control" style="font-size: 13px;height: 2.1rem;">
                                    <option value="" selected="" disabled="">Select Country</option>
                                    @foreach($countries as $row)
                                    <option value="{{ $row->id }}" @if(old('country_id')==$row->id) selected="" @endif>{{ $row->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-2">
                                <label for="uni_type">University Type</label>
                                <select name="uni_type" id="uni_type" class="form-control" style="font-size: 13px;height: 2.1rem;">
                                    <option value="" selected="" disabled="">Select Type</option>
                                    @foreach($uni_types as $type)
                                    <option value="{{$type->id}}" @if(old('uni_type') == $type->id) selected="" @endif>{{$type->name}}</option>
                                    @endforeach
                                    {{-- <option value="university" @if(old('uni_type')=="university") selected="" @endif>University</option>
                                    <option value="college" @if(old('uni_type')=="college") selected="" @endif>College</option> --}}
                                </select>
                            </div>
        
                            <div class="form-group col-md-5">
                                <label for="uni_type">University Name</label>
                                <input style="font-size: 13px;" type="text" name="name" id="name" class="form-control" placeholder="Enter University Name">
                            </div>
        
                            <div class="form-group col-md-1 text-right">
                              <a href="{{ url()->current() }}" class="btn btn-sm btn_sales_import" style="margin-top: 21px;">Reset</a>
                            </div>
                            <div class="form-group col-md-1">
                                <button type="submit" class="btn btn-sm btn_sales_agent" style="margin-top: 21px;">Search</button>
                            </div>
        
                            <!-- <div class="form-group col-md-1">
                                <a href="{{ url()->current() }}" class="btn btn-warning btn-block" style="margin-top: 21px;">Reset</a>
                            </div>
                            <div class="form-group col-md-1">
                                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 21px;">Search</button>
                            </div> -->
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-12">
                <div class="list_tbl_back">
                    <table class="table table-bordered list_table">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>Institution Name</th>
                                <th>Destination Country</th>
                                <th>Type</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approved as $key => $row)
                            @php
                            $i=$approved->currentPage();
                            @endphp
                            <tr>
                                <td class="text-center">{{ ($i-1)*50+$key+1 }}</td>
                                <td><dt>{{ $row->name }}</dt></td>
                                <td>{{ $row->country->name }}</td>
                                <td>{{ $row->uni_type }}</td>

                                <td style="text-align: center;">
                                    <input type="checkbox" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                                </td>
                                <td style="text-align: center;">
                                    <div class="dropdown action_dropdown tooltips modal_view" title="View" data-url="{{ url('admin/universities/view') }}/{{ $row->id }}" data-title="Details">
                                        <i class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 6px 7px;"></i>
                                    </div>
                                    <!-- <span data-link="{{ url('admin/universities/view') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-primary modal_view" data-toggle="tooltip" title="View" data-placement="top" style="padding:0 4px;">
                                        <span class="fa fa-eye"></span>
                                    </span> -->
                                    <a href="{{ url('admin/universities/edit') }}/{{ $row->id }}" class="dropdown action_dropdown tooltips" data-toggle="tooltip" title="Edit">
                                        <i class="fa fa-edit dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 6px 7px;"></i>
                                    </a>
                                    {!! Form::model($approved, ['method' => 'delete', 'route' => ['admin.admin_universities_delete', $row->id], 'class' =>'dropdown action_dropdown tooltips', 'data-toggle' => 'tooltip','title' => 'Delete', 'style'=>'']) !!}
                                    {!! Form::hidden('id', $row->id) !!}
                                        <span class="fa fa-trash dropdown-toggle" style="font-size: 0.7rem; padding: 6px 7px;"></span>
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $approved->appends(request()->input())->links() }}
                </div>
            </div>
        </div>
    </div><!--.container-fluid-->
</div>

 

@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
    {{-- <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script type="text/javascript">
        // $(document).ready(function(){
        //     $('[data-toggle="tooltip"]').tooltip();
        //     $("input[type='checkbox']").rcSwitcher();
        //     $('.table').DataTable();
        // });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('University Informations',link); //modal_call(title,route);
        });

        $('.nav-link').on('click',function(){
            var name = $(this).data('name');
            if(name == 'approved'){
                $('#pending').removeClass('active'); 
                $('#pending').attr('aria-expanded',false);
            }else{
                $('#approved').removeClass('active'); 
                $('#approved').attr('aria-expanded',false);
            }
        });

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/universities/status') }}/"+id;
                var msg_success = 'Status Updated Successfully.';
                var msg_error = 'Something went wrong!';
                $.ajax({
                    url:urll,
                    success: function(data){
                       notify('success',msg_success);
                    },
                    error: function (data) {
                        notify('error',msg_error);
                    }
                });
            },
        });
    </script>

    <script type="text/javascript">
        $('.form-delete').click(function(e){
            e.preventDefault();
            $form = $(this);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",
                closeOnConfirm: false,
                closeOnCancel: false
            });
            $('button.confirm').on('click',function(){
                $form.submit();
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