@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<style type="text/css">
    .serial_count{
        background: #cbeefe;
        position: absolute;
        top: 0;
        right: 0px;
        width: 40px;
        height: 30px;
        text-align: center;
        color: #00a8ff;
        line-height: 1.8;
        border-radius: 0px 5px 5px 0px;
    }
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Customize Course Level Serial</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/course_levels') }}">Course Level List</a>
                            </li>
                            <li class="active">Serial</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">
            {!!Form::open(array('route'=>'admin.course_levels_serials','method'=>'POST'))!!}
                <div class="row">
                    <div class="col-lg-3"></div>
                    <div class="col-lg-6">
                        <div class="dd dd3-blue" id="course_level_serial">
                            <ol class="dd-list simple_with_animation vertical">
                                @foreach($courses as $key => $row)
                                    <li class="dd-item dd3-item" data-id="{{$row->id}}" data-serial="{{$row->serial_count}}">
                                        <div class="dd-handle dd3-handle">Drag</div>
                                        <div class="dd3-content">
                                            <span class="serial_count">{{$row->serial_count}}</span>
                                            {{$row->name}}
                                        </div>
                                        <input type="hidden" name="parent[]" value="{{$row->id}}">
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                    <div class="col-lg-3"></div>
                </div><!--.row-->
                <hr>
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/course_levels/serial') }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-save"></i>
                            </span>
                            Save
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection
@push('scripts')
<script src="{{ asset('/assets/js/lib/nestable/jquery.nestable.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function(){

        var adjustment;

        $("ol.simple_with_animation").sortable({
          group: 'simple_with_animation',
          pullPlaceholder: false,
          // animation on drop
          onDrop: function  ($item, container, _super) {
            var $clonedItem = $('<li/>').css({height: 0});
            $item.before($clonedItem);
            $clonedItem.animate({'height': $item.height()});

            $item.animate($clonedItem.position(), function  () {
              $clonedItem.detach();
              _super($item, container);
            });
          },

          // set $item relative to cursor position
          onDragStart: function ($item, container, _super) {
            var offset = $item.offset(),
                pointer = container.rootGroup.pointer;

            adjustment = {
              left: pointer.left - offset.left,
              top: pointer.top - offset.top
            };

            _super($item, container);
          },
          onDrag: function ($item, position) {
            $item.css({
              left: position.left - adjustment.left,
              top: position.top - adjustment.top
            });
          }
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
@endpush