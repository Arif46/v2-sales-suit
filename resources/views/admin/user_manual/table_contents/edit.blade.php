@extends('admin.layouts.admin')

@section('content')

<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Edit Table of Content</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/table_content/list') }}">Table of Content List</a>
                            </li>
                            <li class="active">Edit</li>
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

            {!! Form::model($tableContent, ['route' => ['admin.table_content.table_content_update', $tableContent->id], 'method' => 'PUT', 'id' => 'manualForm']) !!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="name">
                                Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control" name="name" id="name" value="{{ old('name', $tableContent->name) }}" placeholder="Chapter Name" required>
                        </fieldset>
                    </div>

                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="chapter_id">
                                Chapter
                                <span class="color-red">*</span>
                            </label>
                            <select class="form-control" name="chapter_id" id="chapter_id" required>
                                <option value="0" {{ $tableContent->chapter_id == 0 ? 'selected' : '' }}>Parent</option>
                                @foreach($chapters as $chapter)
                                    <option value="{{ $chapter->id }}" {{ $tableContent->chapter_id == $chapter->id ? 'selected' : '' }}>
                                        {{ $chapter->name }}
                                    </option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div><!--.row-->

                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/table_content/list') }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-arrow-left"></i>
                            </span>
                            Back
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-save"></i>
                            </span>
                            Update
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
        function loadSubChapters(chapterId) {
            let subChapterSelect = $('#sub_chapter_id');
            subChapterSelect.empty();
            subChapterSelect.prop('disabled', true).append('<option value="">Loading sub-chapters...</option>');

            $.ajax({
                url: "{{ route('admin.table_content.get_sub_chapters') }}",
                type: "GET",
                data: { chapter_id: chapterId },
                success: function(response) {
                    subChapterSelect.empty().append('<option value="">Select Sub Chapter</option>');
                    if (response.data && response.data.length > 0) {
                        response.data.forEach(function(subChapter) {
                            subChapterSelect.append(`<option value="${subChapter.id}">${subChapter.name}</option>`);
                        });
                    }
                },
                error: function() {
                    subChapterSelect.empty().append('<option value="">Error loading sub-chapters</option>');
                },
                complete: function() {
                    subChapterSelect.prop('disabled', false);
                }
            });
        }

        $('#chapter_id').change(function() {
            let chapterId = $(this).val();
            if (chapterId && chapterId !== '0') {
                loadSubChapters(chapterId);
            } else {
                $('#sub_chapter_id').empty().append('<option value="">Select Sub Chapter</option>');
            }
        });

        // Optional: load existing subchapters if editing existing record and a chapter is already selected
        @if($tableContent->chapter_id && $tableContent->chapter_id != 0)
            loadSubChapters({{ $tableContent->chapter_id }});
        @endif
    });
</script>
@endpush

@endsection
