@extends('admin.layouts.admin')

@section('content')
@push('css-head')
    
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Active User List</strong></h2>
                    </div>
                </div>
            </div>
        </header>
        <section class="card">
            <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Company Name</th>
                        <th>User Name</th>
                        <th>Last Login</th>
                        <th>Login User</th>
                        <th>Active User</th>
                        <th>Inactive User</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($active_user)>0)
                    @foreach($active_user as $key => $row)
                    <tr>
                        <td>{{ ++$key }}</td>
                        <td>
                            {{ $row->company_data->name }}<br/>
                            <label class="label custom-label" style="font-size: 10px;color: rgb(61, 84, 71);background: rgb(219, 228, 234);">
                                @if($row->is_trial ==1)
                                  Trial
                                @else
                                    {{cn($row,'company_data.package.name')}}  
                                @endif
                            </label>
                             Exp Date: {{date('d M Y', strtotime($row->company_data->expired_date))}}
                        </td>
                        <td>{{ $row->agent_data->name }}</td>
                        <td>
                            {{date('d M Y - h:i:s A',strtotime($row->created_at))}}
                        </td>
                        <td class="text-right">{{ total_login_user($row->company_id) }}</td>
                        <td class="text-right">
                            {{count($row->company_data->active_user)}}
                        </td>
                        <td class="text-right">
                            {{count($row->company_data->inactive_user)}}
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
            {{$companies->links()}}
        </section>
    </div><!--.container-fluid-->
</div><!--.page-content-->
@push('scripts')

@endpush
@endsection