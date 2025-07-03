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
        <style>
            .table thead th {
                background: #f6f8fa;
                color: #000000;
            }
            .form-select:focus {
                border-color: none !important;
                box-shadow: none !important;
            }
            .accordion-button:focus {
                border-color: none !important;
                box-shadow: none !important;
            }
        </style>
        <div class="tab-content mt-3" id="featureTabContent">
            <!-- Table View -->
            <div class="tab-pane fade show active" id="table-view" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-striped" style="border: 1px solid #e1e1e1;">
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
                <!-- Accordion Container -->
                <div class="accordion" id="companyAccordion">
                    @foreach($report as $index => $company)
                        @php
                            $accordionId = 'company-' . $company['company_id'];
                        @endphp

                        <div class="accordion-item mb-2">
                            <h2 class="accordion-header" id="heading-{{ $accordionId }}">
                                <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $accordionId }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse-{{ $accordionId }}">
                                    {{ $company['company_name'] }}
                                </button>
                            </h2>
                            <div id="collapse-{{ $accordionId }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading-{{ $accordionId }}" data-bs-parent="#companyAccordion">
                                <div class="accordion-body">
                                    @foreach($features as $feature)
                                        @php
                                            $label = $feature['label'];
                                            $count = $company[$label.'_count'] ?? 0;
                                            $percent = $company[$label.'_percent'] ?? 0;
                                        @endphp
                                        <div class="mb-3">
                                            <strong>{{ ucfirst(str_replace('_', ' ', $label)) }}:</strong> {{ $count }}
                                            <div class="progress mt-1">
                                                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                                    {{ $percent }}%
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        
            <!-- Chart View -->
            <div class="tab-pane fade" id="chart-view" role="tabpanel" style="overflow-x: scroll; min-width:100%;">
                <div class="mb-3">
                    <label for="companySelect" class="form-label">Select Company:</label>
                    <select class="form-select" id="companySelect">
                        <option disabled selected>Select a company</option>
                        @foreach($report as $company)
                            <option value="{{ $company['company_id'] }}">{{ $company['company_name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Chart Container -->
                <div>
                    <canvas id="companyFeatureChart" height="auto"></canvas>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Bundle JS (includes accordion functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const report = @json($report);
        const features = @json($features);
        const ctx = document.getElementById('companyFeatureChart').getContext('2d');

        let chartInstance;

        // Event Listener for Dropdown Change
        document.getElementById('companySelect').addEventListener('change', function () {
            const companyId = this.value;
            const company = report[companyId];

            if (!company) return;

            // Prepare Feature Data
            const featureLabels = features.map(f => f.label.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()));
            const usageCounts = features.map(f => company[f.label + '_count'] || 0);
            const usagePercents = features.map(f => company[f.label + '_percent'] || 0);

            // Destroy previous chart if exists
            if (chartInstance) {
                chartInstance.destroy();
            }

            // Create New Bar Chart
            chartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: featureLabels,
                    datasets: [
                        {
                            label: 'Feature Usage Count',
                            data: usageCounts,
                            backgroundColor: '#4e73df',
                        },
                        {
                            label: 'Feature Usage %',
                            data: usagePercents,
                            backgroundColor: '#1cc88a',
                            yAxisID: 'percentageAxis',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Feature Usage for ' + company.company_name
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                        },
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Features'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'Usage Count'
                            },
                            beginAtZero: true
                        },
                        percentageAxis: {
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Usage %'
                            },
                            beginAtZero: true,
                            min: 0,
                            max: 100,
                            ticks: {
                                callback: function (value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });
        });
    });
</script>
@endsection