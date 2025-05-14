@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>User Manual Management</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/content_upload/list') }}">User Manual List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>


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

        <div class="box-typical box-typical-padding">
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-no-border alert-txt-colored alert-close alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul>
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                </div>
            @endif
            {!!Form::open(array('route'=>'admin.content_upload.content_upload_store','method'=>'POST', 'id'=>'manualForm'))!!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="chapter_id">
                                Chapter
                                <span class="color-red">*</span>
                            </label>
                            <select class="form-control" name="chapter_id" id="chapter_id" required>
                                <option value="">Select Chapter</option>
                                @foreach($chapters as $chapter)
                                    <option value="{{ $chapter->id }}">{{ $chapter->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="sub_chapter_id">
                                Sub Chapter
                            </label>
                            <select class="form-control" name="sub_chapter_id" id="sub_chapter_id">
                                <option value="">Select Sub Chapter</option>
                                @if(isset($subChapters))
                                    @foreach($subChapters as $subChapter)
                                        <option value="{{ $subChapter->id }}">{{ $subChapter->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </fieldset>
                    </div>
                </div><!--.row-->
                
                <div class="row">
                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="content">
                                Manual Content
                                <span class="color-red">*</span>
                            </label>
                            <textarea class="form-control summernote" name="content" id="content" rows="10" required></textarea>
                        </fieldset>
                    </div>
                </div><!--.row-->

                <div class="row">
                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold d-flex align-items-center" for="tags">
                                <span>Tags </span>
                                <small class="text-muted ms-2 pl-1"> (use commas or press Enter to separate)</small>
                            </label>
                            <input type="text" class="form-control" name="tags" id="tags" placeholder="e.g. leads, account, report">
                        </fieldset>
                    </div>

                    {{-- serial number input --}}
                    {{-- <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="serial_number">
                                Serial Number
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="serial_number" id="serial_number" placeholder="e.g. 1.1, 2.3.4" required>
                        </fieldset>
                    </div> --}}
                </div>
                

                
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/content_upload/create') }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-save"></i>
                            </span>
                            Submit
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
    
    $(document).ready(function() {

        var input = document.querySelector('#tags');
        new Tagify(input);

        // Initialize summernote editor
        $('.summernote').summernote({
            height: 300,
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['insert', ['link', 'picture', 'video', 'table', 'hr']],
                ['view', ['fullscreen', 'codeview']],
                ['help', ['help']]
            ]
        });
        
        // Function to load subchapters
        function loadSubChapters(chapterId) {
            if (!chapterId) return;
            
            // Get the sub-chapter select element
            let subChapterSelect = $('#sub_chapter_id');
            
            // Show loading state
            subChapterSelect.empty();
            subChapterSelect.prop('disabled', true);
            subChapterSelect.append('<option value="">Loading sub-chapters...</option>');
            
            $.ajax({
                url: "{{ route('admin.content_upload.get_sub_chapters') }}",
                type: "GET",
                data: {
                    chapter_id: chapterId
                },
                success: function(response) {
                    subChapterSelect.empty();
                    subChapterSelect.append('<option value="">Select Sub Chapter</option>');
                    
                    if (response.data && response.data.length > 0) {
                        response.data.forEach(function(subChapter) {
                            subChapterSelect.append(`<option value="${subChapter.id}">${subChapter.name}</option>`);
                        });
                    }
                    $('.summernote').summernote('code', '');
                    if (response.user_manual_content) {
                        $('.summernote').summernote('code', response.user_manual_content['content']);
                    } else {
                        $('.summernote').summernote('code', '');
                    }

                    // set serial number
                    if (response.user_manual_content) {
                        $('#serial_number').val(response.user_manual_content['serial']);
                    } else {
                        $('#serial_number').val('');
                    }

                    if (response.tags && response.tags.length > 0) {
                        // Extract tag names from the tags array
                        const tagNames = response.tags.map(tag => tag.tag);
                        $('#tags').val(tagNames.join(','));
                        
                        // If you're using Tagify, you need to update it like this:
                        const tagify = $('#tags')[0].tagify;
                        if (tagify) {
                            tagify.removeAllTags(); // Clear existing tags
                            tagify.addTags(tagNames); // Add new tags
                        }
                    } else {
                        $('#tags').val('');
                        const tagify = $('#tags')[0].tagify;
                        if (tagify) {
                            tagify.removeAllTags();
                        }
                    }
                },
                error: function(xhr) {
                    subChapterSelect.empty();
                    subChapterSelect.append('<option value="">Error loading sub-chapters</option>');
                    console.error('Error loading sub chapters');
                },
                complete: function() {
                    subChapterSelect.prop('disabled', false);
                }
            });
        }
        
        // Load sub-chapters when chapter is selected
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

        // When sub chapter is selected
        $('#sub_chapter_id').change(function() {
            var chapterId = $('#chapter_id').val();
            var subChapterId = $(this).val();

            if (!chapterId || !subChapterId) {
                $('.summernote').summernote('code', '');
                return;
            }

            $.ajax({
                url: "{{ route('admin.content_upload.get_sub_chapter_content') }}",
                type: "GET",
                data: {
                    chapter_id: chapterId,
                    sub_chapter_id: subChapterId
                },
                success: function(response) {
                    if (response.user_manual_content) {
                        $('.summernote').summernote('code', response.user_manual_content['content']);
                    } else {
                        $('.summernote').summernote('code', '');
                    }

                    if (response.user_manual_content) {
                        $('#serial_number').val(response.user_manual_content['serial']);
                    } else {
                        $('#serial_number').val('');
                    }

                    if (response.tags && response.tags.length > 0) {                       
                        // Extract tag names from the tags array
                        // console.log(response.tags);
                        const tagNames = response.tags.map(tag => tag.tag);
                        $('#tags').val(tagNames.join(','));
                        
                        // If you're using Tagify, you need to update it like this:
                        const tagify = $('#tags')[0].tagify;
                        if (tagify) {
                            tagify.removeAllTags(); // Clear existing tags
                            tagify.addTags(tagNames); // Add new tags
                        }
                    } else {
                        // alert('No tags found for this sub chapter.');
                        $('#tags').val('');
                        const tagify = $('#tags')[0].tagify;
                        if (tagify) {
                            tagify.removeAllTags();
                        }
                    }
                },
                error: function(xhr) {
                    console.error('Error fetching sub-chapter content');
                    $('.summernote').summernote('code', '');
                }
            });
        });

    });
</script>
@endpush

@endsection