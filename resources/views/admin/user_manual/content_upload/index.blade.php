@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">


<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css') }}">

@endpush
<div class="page-content pr-3" style="padding-top: 90px;">

    @if ($message = Session::get('success'))
    <div class="row mb-1">
        <div class="col-md-12">
            <div class="alert alert-success" style="font-size: small; border-color: #e0f3e1 !important;padding: 10px;">
              {{@$message}}
            </div>
        </div>
    </div>
    @endif
    @if ($message = Session::get('error'))
        <div class="row mb-1">
            <div class="col-md-12">
                <div class="alert alert-danger" style="font-size: small; border-color: #158a1b !important;padding: 10px;">
                {{@$message}}
                </div>
            </div>
        </div>
    @endif

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 text-right">
                <div class="top_btn_part">
                    <a href="{{ url('admin/content_upload/create') }}" class="btn btn-inline btn-secondary pull-right">
                        <i class="fa fa-plus"></i>
                        Add Content
                     </a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="list_tbl_back">
                    <table class="table table-bordered list_table">
                        <thead class="thead-dark">
                            <tr style="width: 100%;">
                                <th class="text-center">SL</th>
                                <th class="text-center">Name</th>
                                {{-- <th class="text-center">Sub Chapter Name</th> --}}
                                <th class="text-center">Content</th>
                                <th class="text-center">Updated Info</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($contents->count() > 0)
                                @foreach($contents as $key => $content)
                                    <tr style="width: 100%;">
                                        <td class="text-center">{{ $key + 1 }}</td>
                                        <td class="text-center">
                                            @if($content->sub_chapter_id)
                                                <span class="chapter-name" style="font-weight: bold;" title="chapter name">{{ $content->chapter_name }}</span>
                                                &gt;&gt;&gt; 
                                                <span class="sub-chapter-name" style="font-style: italic; color: #555;" title="sub chapter name">{{ $content->sub_chapter_name }}</span>
                                            @else
                                                <span class="chapter-name" style="font-weight: bold;" title="chapter name">{{ $content->chapter_name }}</span>
                                            @endif
                                        </td>
                                        
                    
                                        @php
                                            $words = explode(' ', strip_tags($content->content));
                                            $limitedWords = implode(' ', array_slice($words, 0, 30));
                                        @endphp
                                        <td class="text-left" style="text-align: left;">
                                            {{ $limitedWords }}{{ count($words) > 30 ? '...' : '' }}
                                        </td>
                    
                                        <td class="text-center">
                                            @if($content->updated_by || $content->created_by)
                                                {{-- <strong>Updated By:</strong>  --}}
                                                 <strong> {{ $content->updated_by_name ?? $content->created_by_name ?? 'N/A' }} </strong>
                                                <br>
                                                {{-- <strong>Added/Updated Time:</strong> --}}
                                                @if($content->updated_at)
                                                    {{ $content->updated_at->format('d M Y, h:i A') }}
                                                @elseif($content->created_at)
                                                    {{ $content->created_at->format('d M Y, h:i A') }}
                                                @else
                                                    N/A
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </td>
                    
                                        <td class="text-center">
                                            <a href="{{ url('admin/content_upload/edit/'.$content->id) }}" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                    
                                            <a href="javascript:void(0);" class="btn btn-sm btn-danger delete-button" 
                                                data-id="{{ $content->id }}" 
                                                data-url="{{ url('admin/content_upload/delete/'.$content->id) }}" 
                                                data-toggle="tooltip" 
                                                title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr style="width: 100%;">
                                    <td colspan="7" class="text-center">No data found</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    
                </table>

                {{$contents->appends(request()->all())->links('pagination::default')}}

                </div>
            </div>
        </div>

    </div><!--.container-fluid-->
</div><!--.page-content-->



@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js') }}"></script>


<script type="text/javascript">
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
<script type="text/javascript">
$(function(){

    // $('#filterBtn').click(function(){
    //     //alert('ok');
    //   if ($('input[value=""]').length > 0) {
    //     //console.log('some fields are empty!')
    //     pop_up_msg('some fields are empty!');
    //     return false; 
    //   }
    // });

    $('.payment_method').on('click', function(e){ 

              var self =$(this); 
              var id =$(this).data('id'); 
              var change_method =$(this).data('sval');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id, 
                'payment_method':change_method, 
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to change method of payment ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'payment_method'])}}" ,form_data).done(function(res){ 

                              pop_up_msg(res.msg);
                              window.location.reload();

                        }).fail(function(error){

                              let msg='Sorry!, form submission failed try again later.';

                              if(error.responseJSON.msg){
                                  msg=error.responseJSON.msg;
                              }

                              pop_up_msg(msg, 'error');  
                        }); 
                     } 
                }); 
        });

    $(".date").flatpickr({
        maxDate : "today",
        dateFormat:"d M Y",
    });

    $("#invoice_date,#expire_date,#payment_date,#renewal_date").flatpickr({
        // maxDate : "today",
        dateFormat:"d M Y",
        mode: "range"
    });

    

    // var expired_date_to=$("#date_to").flatpickr({
    //     maxDate : "today",
    //     dateFormat:"d M Y"
    // });

    // $("#date_from").flatpickr({
    //   dateFormat: "d M Y",
    //   maxDate: "today",
    //   onChange:function(selectedDates, dateStr, instance){
    //     expired_date_to.config.minDate=dateStr;
    //     // $(".expired_date_to").flatpickr({
    //     //     dateFormat: "d M Y",
    //     //     minDate: dateStr
    //     // });
    //   }
    // });

});
</script>
@endpush
@endsection