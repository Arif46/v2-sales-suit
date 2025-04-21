@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>User Manual Entry</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/user_manual/list') }}">User Manual List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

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
            {!!Form::open(array('route'=>'admin.user_manual.user_manual_store','method'=>'POST', 'id'=>'manualForm'))!!}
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
                        <a href="{{ url('admin/user_manual/create') }}" class="btn btn-inline btn-secondary pull-left">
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
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        // Show/hide new chapter input
        $('#chapter_id').change(function() {
            if ($(this).val() == '0') {
                $('#new_chapter_div').show();
                $('#new_chapter').prop('required', true);
            } else {
                $('#new_chapter_div').hide();
                $('#new_chapter').prop('required', false);
                // Load subchapters when chapter is selected
                loadSubChapters($(this).val());
            }
        });
        
        // Show/hide new sub chapter input
        $('#sub_chapter_id').change(function() {
            if ($(this).val() == '0') {
                $('#new_sub_chapter_div').show();
                $('#new_sub_chapter').prop('required', true);
            } else {
                $('#new_sub_chapter_div').hide();
                $('#new_sub_chapter').prop('required', false);
            }
        });
        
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
            
            $.ajax({
                url: "{{ route('admin.user_manual.get_sub_chapters') }}", // get_sub_chapters route
                type: "GET",
                data: {
                    chapter_id: chapterId
                },
                success: function(response) {
                    let subChapterSelect = $('#sub_chapter_id');
                    subChapterSelect.empty();
                    subChapterSelect.append('<option value="">Select Sub Chapter</option>');
                    
                    if (response.data && response.data.length > 0) {
                        response.data.forEach(function(subChapter) {
                            subChapterSelect.append(`<option value="${subChapter.id}">${subChapter.name}</option>`);
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Error loading sub chapters');
                }
            });
        }
    });
</script>
@endpush

@endsection