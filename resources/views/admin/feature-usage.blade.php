@extends('admin.layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">📊 Feature Usage Report</h2>

    @if(count($report) === 0)
        <div class="alert alert-warning">No usage data available.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Company ID</th>
                        <th>Company</th>

                        @foreach($features as $feature)
                            <th>{{ ucfirst($feature['label']) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($report as $row)
                        <tr>
                            <td>{{ $row['company_id'] }}</td>
                            <td><strong>{{ $row['company_name'] }}</strong>
                                <br>
                                Expire Date : {{ \Carbon\Carbon::parse($row['expired_date'])->format('Y-m-d') }}
                            </td>

                            @foreach($features as $feature)
                                @php
                                    $countKey = $feature['label'] . '_count';
                                    $percentKey = $feature['label'] . '_percent';
                                @endphp
                                <td>{{ $row[$countKey] ?? 0 }}
                                    <br>
                                    <label class="badge badge-secondary">{{ $row[$percentKey] ?? 0 }}%</label>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection