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
                        <h3>Edit User Manual</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li><a href="{{ route('admin.content_upload.content_upload_list') }}">User Manual List</a></li>
                            <li class="active">Edit Manual</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {!! Form::model($userManualContent, ['route' => ['admin.content_upload.content_upload_update', $userManualContent->id], 'method' => 'PUT']) !!}
                <div class="row">
                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold">Chapter <span class="color-red">*</span></label>
                            <select class="form-control" name="chapter_id" id="chapter_id" required>
                                <option value="">Select Chapter</option>
                                @foreach($chapters as $chapter)
                                    <option value="{{ $chapter->id }}" {{ $chapter->id == $userManualContent->chapter_id ? 'selected' : '' }}>{{ $chapter->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    <div class="col-lg-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold">Sub Chapter</label>
                            <select class="form-control" name="sub_chapter_id" id="sub_chapter_id">
                                <option value="">Select Sub Chapter</option>
                                @foreach($subChapters as $chapter)
                                    <option value="{{ $chapter->id }}" {{ $chapter->chapter_id == $userManualContent->chapter_id ? 'selected' : '' }}>{{ $chapter->name }}</option>
                                @endforeach
                            </select>                            
                        </fieldset>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold">Manual Content <span class="color-red">*</span></label>
                            <textarea class="form-control summernote" name="content" rows="10" id="content" required>{{ old('content', $userManualContent->content) }}</textarea>
                        </fieldset>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ route('admin.content_upload.content_upload_list') }}" class="btn btn-inline btn-secondary pull-left">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
                            <i class="fa fa-save"></i> Update
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<script>


    $(document).ready(function () {
        $('.summernote').summernote({ height: 300 });

        $('#chapter_id').change(function () {
            alert('shahin');
            var chapterId = $(this).val();
            let subChapterSelect = $('#sub_chapter_id');
            var subchapter_id = $('#sub_chapter_id').val();
            subChapterSelect.empty().append('<option value="">Loading...</option>').prop('disabled', true);

            if (chapterId) {
                $.ajax({
                    url: "{{ route('admin.content_upload.get_sub_chapters') }}",
                    type: 'GET',
                    data: { 
                        chapter_id: chapterId,
                        sub_chapter_id: subchapter_id // Pass the selected sub chapter ID
                     },
                    success: function (response) {
                        subChapterSelect.empty().append('<option value="">Select Sub Chapter</option>');
                        response.data.forEach(function (item) {
                            subChapterSelect.append(`<option value="${item.id}">${item.name}</option>`);
                        });
                        // response.user_manual_content if exists then set to textarea
                        if (response.user_manual_content) {
                            $('.summernote').summernote('code', response.user_manual_content['content']);
                        } else {
                            $('.summernote').summernote('code', '');
                        }
                    },
                    complete: function () {
                        subChapterSelect.prop('disabled', false);
                    },
                    error: function () {
                        subChapterSelect.empty().append('<option value="">Error loading</option>');
                    }
                });
            }
        });

        // Optional: Preload sub chapters if a sub_chapter_id already exists
        // @if($userManualContent->sub_chapter_id)
        //     $('#chapter_id').trigger('change');
        // @endif
    });

    // $(document).ready(function () {
    //     const selectedSubChapterId = "{{ $userManualContent->sub_chapter_id }}";
    //     console.log(selectedSubChapterId);
    //     const chapterId = $('#chapter_id').val();
    //     var subchapter_id = $('#sub_chapter_id').val();

    //     if (chapterId) {
    //         $.ajax({
    //             url: "{{ route('admin.content_upload.get_sub_chapters') }}",
    //             type: 'GET',
    //             data: { 
    //                 chapter_id: chapterId,
    //                 sub_chapter_id: 6 // Pass the selected sub chapter ID
    //             },
    //             success: function (response) {
    //                 let subChapterSelect = $('#sub_chapter_id');
    //                 subChapterSelect.empty().append('<option value="">Select Sub Chapter</option>');
    //                 response.data.forEach(function (item) {
    //                     const isSelected = item.id == selectedSubChapterId ? 'selected' : '';
    //                     subChapterSelect.append(`<option value="${item.id}" ${isSelected}>${item.name}</option>`);
    //                 });

    //                 // $('.summernote').summernote('code', '');
    //                 if (response.user_manual_content) {
    //                     $('.summernote').summernote('code', response.user_manual_content['content']);
    //                 } else {
    //                     $('.summernote').summernote('code', '');
    //                 }
    //             }
    //         });
    //     }
    // });

    
</script>

<script type="text/javascript">
    $('#chapter_id').change(function () {
        $('.summernote').summernote({ height: 300 });

        var chapterId = $(this).val();
        let subChapterSelect = $('#sub_chapter_id');
        var subchapter_id = $('#sub_chapter_id').val();
        subChapterSelect.empty().append('<option value="">Loading...</option>').prop('disabled', true);

        if (chapterId) {
            $.ajax({
                url: "{{ route('admin.content_upload.get_sub_chapters') }}",
                type: 'GET',
                data: { 
                    chapter_id: chapterId,
                    sub_chapter_id: subchapter_id // Pass the selected sub chapter ID
                    },
                success: function (response) {
                    subChapterSelect.empty().append('<option value="">Select Sub Chapter</option>');
                    response.data.forEach(function (item) {
                        subChapterSelect.append(`<option value="${item.id}">${item.name}</option>`);
                    });
                    // response.user_manual_content if exists then set to textarea
                    if (response.user_manual_content) {
                        $('.summernote').summernote('code', response.user_manual_content['content']);
                    } else {
                        $('.summernote').summernote('code', '');
                    }
                },
                complete: function () {
                    subChapterSelect.prop('disabled', false);
                },
                error: function () {
                    subChapterSelect.empty().append('<option value="">Error loading</option>');
                }
            });
        }
    });


     // When sub chapter is selected
     $('#sub_chapter_id').change(function() {
        $('.summernote').summernote({ height: 300 });
            var chapterId = $('#chapter_id').val();
            var subChapterId = $(this).val();

            if (!chapterId || !subChapterId) {
                $('.summernote').summernote('code', '');
                return;
            }
            // alert('shahin');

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
                },
                error: function(xhr) {
                    console.error('Error fetching sub-chapter content');
                    $('.summernote').summernote('code', '');
                }
            });
        });


</script>



@endpush

@endsection
