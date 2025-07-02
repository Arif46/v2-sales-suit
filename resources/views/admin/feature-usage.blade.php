@extends('admin.layouts.admin')

@section('content')
<div class="page-content pr-3" style="padding-top: 90px;">
    <div class="container-fluid">
        <h2 class="mb-4">📊 Feature Usage Report</h2>

        @if(count($report) === 0)
            <div class="alert alert-warning">No usage data available.</div>
        @else
        <ul class="nav nav-tabs" id="featureTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="table-tab" data-bs-toggle="tab" data-bs-target="#table-view" type="button" role="tab">
                    Table View
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="card-tab" data-bs-toggle="tab" data-bs-target="#card-view" type="button" role="tab">
                    Progress-bar View
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="chart-tab" data-bs-toggle="tab" data-bs-target="#chart-view" type="button" role="tab">
                    Chart View
                </button>
            </li>
        </ul>
        
        <div class="tab-content mt-3" id="featureTabContent">
            <!-- Table View -->
            <div class="tab-pane fade show active" id="table-view" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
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
            </div>
        
            <!-- Card View -->
            <div class="tab-pane fade" id="card-view" role="tabpanel">
                @foreach($report as $company)
                    <div class="card mb-4">
                        <div class="card-header">{{ $company['company_name'] }}</div>
                        <div class="card-body">
                            @foreach($features as $feature)
                                @php
                                    $label = $feature['label'];
                                    $count = $company[$label.'_count'];
                                    $percent = $company[$label.'_percent'];
                                @endphp
                                <p><strong>{{ ucfirst($label) }}:</strong> {{ $count }}</p>
                                <div class="progress mb-2">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                        {{ $percent }}%
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        
            <!-- Chart View -->
            <div class="tab-pane fade" id="chart-view" role="tabpanel" style="overflow-x: scroll; min-width:100%;">
                <canvas id="featureUsageChart" style="min-width: {{ count($report) * 80 }}px; height: auto; overflow-x: scroll;"></canvas>
            </div>
        </div>
        @endif
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('featureUsageChart').getContext('2d');

        const labels = @json(array_column($report, 'company_name'));
        const datasets = [];

        @foreach($features as $feature)
            datasets.push({
                label: '{{ ucfirst($feature['label']) }}',
                data: [
                    @foreach($report as $company)
                        {{ $company[$feature['label'].'_count'] ?? 0 }},
                    @endforeach
                ],
                borderWidth: 1
            });
        @endforeach

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Feature Usage by Company'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    },
                }
            }
        });
    });
</script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection