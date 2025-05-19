@extends('admin.layouts.admin')

@section('content')

@push('css-head')
 <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
 <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<style type="text/css">
   
    .search_filter_box {
        width: 100%;
        float: left;
        padding: 15px 15px 15px 15px;
        background: #fbfbfb !important;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .search_filter_box .form-group {
        margin-right: 8px;
        margin-bottom: 0px;
    }

    .form-control {
        font-size: 13px;
    }
    select.form-control:not([size]):not([multiple]){
        height: 33px !important;
    }
   
     .filter_top_part {
        background: #dedbf1;
        border-radius: 0.25rem;
        padding: 10px 10px 15px;
    }

    .filter_top_part .form-label {
        color: #5d5d5d !important;
        font-size: 12px;
        font-weight: 600;
    }

    .filter_top_part .form-group {
        margin-bottom: 0;
    }

    .box-white{
     float: unset;
    }


      .cancel_button {
          background-color: #ffc107;
          border-width: 1px;
          border-color: #ffc107;
          color: #fff;
          border-radius: 30px;
          padding: 0 15px;
          height: 28px;
          font-size: .9rem;
          margin-right: 8px !important;
      }


      .top_btn_part{
        display: flex;
        margin-left: auto;
        width: fit-content;
        top: -12px;
        position: relative;
      }
      .dateNicon input{
        background: #fff !important;
        border-right: none;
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
</style>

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

            <div class="col-md-12">
                <form action="{{ url()->current() }}" method="GET" id="filterBtn">
                    <div class="box-white" style="margin-bottom: 25px; border-radius: 4px; padding: 0px;">
                        <div class="filter_top_part" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;">
                        <input type="hidden" name="search" value="search" class="d-none">
                        
                        <div class="form-row mt-2">
                            
                            <div class="col-md-3 form-group">
                                <label class="form-label">  Chapter Name  </label>
                                <select id="chapter_id" name="chapter_id" class="form-control">
                                    <option value="" disabled="" selected="">Select Chapter</option>
                                    @foreach($chapters as $id=>$item)
                                    <option value="{{$item->id}}"  {{ old('chapter_id', request()->chapter_id) == $item->id ? 'selected' : '' }}>{{$item->name}}</option>
                                    @endforeach                                      
                                </select>
                            </div>

                            <div class="col-md-3 form-group">
                                <label class="form-label">   Sub Chapter Name  </label>
                                <select id="sub_chapter_id" name="sub_chapter_id" class="form-control"> 
                                    <option selected="" value="">Select Sub Chapter</option>
                                    @if(old('chapter_id', request()->chapter_id)) 
                                    @foreach($subChapters as $subChapter)
                                        <option value="{{ $subChapter->id }}" {{ old('sub_chapter_id', request()->sub_chapter_id) == $subChapter->id ? 'selected' : '' }}>
                                            {{ $subChapter->name }}
                                        </option>
                                    @endforeach
                                @endif
                                </select>
                            </div>

                            <div class="col-md-3 form-group">
                                <label class="form-label"> Search  </label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', request()->name) }}" placeholder="chapter, sub chapter name, tags">                            
                            </div>

                            <div class="col-md-3 form-group mt-4 pl-4">
                                <div class="left text-left">
                                    <button type="submit" class="btn submit_button mr-1">Search</button>
                                    <a href="{{ url()->current() }}" class="btn cancel_button tooltips" title="" data-original-title="Refresh" aria-describedby="tooltip113250">
                                      <i class="fa fa-refresh" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                              
                          </div>
                         

                        {{-- <hr class="m-0 mb-2">   
                        <div class="counter_part my-1 px-2 pb-2">
                          <div class="left">
                             
                          </div>
                          <div class="right text-right">
                              <button type="submit" class="btn submit_button mr-1">Search</button>
                              <a href="{{ url()->current() }}" class="btn cancel_button tooltips" title="" data-original-title="Refresh" aria-describedby="tooltip113250">
                                <i class="fa fa-refresh" aria-hidden="true"></i>
                              </a>
                          </div>
                        </div> --}}
                    </div>
                </form> 
            </div>

            <div class="row">
                <div class="col-md-6">
                    <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Content List</strong></h2>
                </div>

                <div class="col-md-6 text-right">
                    <div class="top_btn_part">
                        <a href="{{ url('admin/content_upload/create') }}" class="btn btn-inline btn-secondary pull-right">
                            <i class="fa fa-plus"></i>
                            Add Content
                        </a>
                    </div>
                </div>
            </div><!--.row-->

            <div class="row">
                <div class="col-md-12">
                    <div class="list_tbl_back">
                        <table class="table table-bordered list_table">
                            <thead class="thead-dark">
                                <tr style="width: 100%;">
                                    <th class="text-center">SL</th>
                                    <th class="text-center">Name</th>
                                    {{-- <th class="text-center">Sub Chapter Name</th> --}}
                                    <th class="text-center">Content</th>
                                    <th class="text-center">Last Modify</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($contents->count() > 0)
                                    @foreach($contents as $key => $content)
                                        <tr style="width: 100%;">
                                            <td class="text-center">{{ $key + 1 }}</td>
                                            <td class="text-left" style="width:15%">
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
                                                $limitedWords = implode(' ', array_slice($words, 0, 15));
                                            @endphp
                                            <td class="text-left" style="text-align: left;">
                                                {{ $limitedWords }}{{ count($words) > 15 ? '...' : '' }}
                                            </td>
                        
                                            <td class="text-center" style="width:15%">
                                                @if($content->updated_by || $content->added_by)
                                                    {{-- <strong>Updated By:</strong>  --}}
                                                    <strong> 
                                                        @if($content->updated_by_name)
                                                        {{ $content->updated_by_name }}
                                                        @elseif($content->created_by_name)
                                                            {{ $content->created_by_name }}
                                                        @else
                                                            N/A
                                                        @endif
                                                    </strong>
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

                                            <td>
                                                  <input type="checkbox" name="status{{ $content->id }}" @if($content->status == 1) {{ 'checked' }} @endif data-id="{{ $content->id }}">
                                                
                                            </td>
                        
                                            <td class="text-center" style="width:20%">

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

                                              
                                                <button class="btn btn-sm btn-info copy-link-button" 
                                                    data-toggle="tooltip" 
                                                    title="Copy Link"
                                                    data-link="{{ env('CRM_BASE_URL') }}/agent/user-guideline?chapter={{ $content->chapter_id }}&sub_chapter={{ $content->sub_chapter }}">
                                                    <i class="fa fa-copy"></i>
                                                </button>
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
            </div><!--.row-->
        </div>

    </div><!--.container-fluid-->
</div><!--.page-content-->



@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js') }}"></script>

   <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script>
    let oldChapterId = @json(old('chapter_id', request()->chapter_id));
    let oldSubChapterId = @json(old('sub_chapter_id', request()->sub_chapter_id));
</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Copy link functionality
        document.querySelectorAll('.copy-link-button').forEach(button => {
            button.addEventListener('click', function() {
                const link = this.getAttribute('data-link');
                copyToClipboard(link, this);
            });
        });

        function copyToClipboard(text, button) {
            // Method 1: Modern clipboard API
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    showCopySuccess(button);
                }).catch(err => {
                    // If clipboard API fails, try fallback method
                    useFallbackCopyMethod(text, button);
                });
            } 
            // Method 2: Fallback for older browsers
            else {
                useFallbackCopyMethod(text, button);
            }
        }

        function useFallbackCopyMethod(text, button) {
            // Create a temporary textarea element
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.style.position = 'fixed';  // Prevent scrolling to bottom
            document.body.appendChild(textarea);
            textarea.select();
            
            try {
                const successful = document.execCommand('copy');
                if (successful) {
                    showCopySuccess(button);
                } else {
                    showCopyError(button);
                }
            } catch (err) {
                showCopyError(button);
            } finally {
                document.body.removeChild(textarea);
            }
        }

        function showCopySuccess(button) {
            // Change button appearance temporarily to show success
            const originalInnerHTML = button.innerHTML;
            const originalClass = button.className;
            
            button.innerHTML = '<i class="fa fa-check"></i>';
            button.className = originalClass.replace('btn-info', 'btn-success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                button.innerHTML = originalInnerHTML;
                button.className = originalClass;
            }, 2000);
        }

        function showCopyError(button) {
            const originalInnerHTML = button.innerHTML;
            button.innerHTML = '<i class="fa fa-times"></i>';
            button.className = button.className.replace('btn-info', 'btn-danger');
            
            setTimeout(() => {
                button.innerHTML = originalInnerHTML;
                button.className = button.className.replace('btn-danger', 'btn-info');
            }, 2000);
            
            alert('Failed to copy link. Please try again or copy manually.');
        }
    });
</script>

<script type="text/javascript">

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
 //               var urll="{{ url('admin/content_upload/status') }}/"+id;
                var urll = "{{ url('admin/content_upload/status') }}/" + id;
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

    $(document).ready(function () {
        $('.delete-button').click(function (e) {
            e.preventDefault();
            var url = $(this).data('url');
            var id = $(this).data('id');

            swal({
                title: "Are you sure?",
                text: "This action cannot be undone. Do you want to delete this entry?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn btn-md btn-danger",
                cancelButtonClass: "btn btn-md btn-light",
                confirmButtonText: "Yes, delete it!",
                closeOnConfirm: false,
            }, function (isConfirm) {
                if (isConfirm) {
                    window.location.href = url;
                }
            });
        });
    });

</script>

<script type="text/javascript">
$(function(){

    function loadSubChapters(chapterId) 
    {
        if (!chapterId) return;

        let subChapterSelect = $('#sub_chapter_id');

        // Show loading state
        subChapterSelect.empty();
        subChapterSelect.prop('disabled', true);
        subChapterSelect.append('<option value="">Loading sub-chapters...</option>');

        $.ajax({
            url: "{{ route('admin.content_upload.get_sub_chapters') }}",
            type: "GET",
            data: { chapter_id: chapterId },
            success: function(response) {
                subChapterSelect.empty();
                subChapterSelect.append('<option value="">Select Sub Chapter</option>');

                if (response.data && response.data.length > 0) {
                    response.data.forEach(function(subChapter) {
                        console.log(oldSubChapterId);
                        let selected = subChapter.id == oldSubChapterId ? 'selected' : '';
                        subChapterSelect.append(`<option value="${subChapter.id}" ${selected}>${subChapter.name}</option>`);
                    });
                }
            },
            error: function(xhr) {
                subChapterSelect.empty();
                subChapterSelect.append('<option value="">Error loading sub-chapters</option>');
                console.error('Error loading sub-chapters');
            },
            complete: function() {
                subChapterSelect.prop('disabled', false);
            }
        });
    }

    $(document).ready(function() {
        let chapterId = $('#chapter_id').val();
        if (chapterId && chapterId !== '0') {
            loadSubChapters(chapterId);
        }
    });

    $('#chapter_id').change(function() {
        var chapterId = $(this).val();
        if (chapterId && chapterId !== '0') {
            loadSubChapters(chapterId);
        } else {
            // Clear sub-chapter dropdown if no chapter is selected
            let subChapterSelect = $('#sub_chapter_id');
            subChapterSelect.empty();
            subChapterSelect.append('<option value="">Select Sub Chapter</option>');
        }
    });


});
</script>
@endpush
@endsection