@push('title') Coming Soon || @endpush
@extends('agent.layouts.admin')

@section('content')
@push('css-head')

@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2>Coming Soon ...</h2>
                    </div>
                    <div class="tbl-cell">
                        {{-- <a href="{{ url('agent/appointments/create') }}" class="btn btn-inline btn-secondary pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-plus"></i>
                            </span>
                            Create new
                        </a> --}}
                    </div>
                </div>
            </div>
        </header>
    </div><!--.container-fluid-->
</div><!--.page-content-->
@push('scripts')

@endpush
@endsection