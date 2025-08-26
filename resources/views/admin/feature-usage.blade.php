@extends('admin.layouts.admin')

@section('content')
<div class="page-content pr-3" style="padding-top: 90px;">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📊 Feature Usage Report</h2>
            <a href="{{ url('admin/export-feature-usage') }}" class="btn btn-success" style="padding-bottom: 10px;">
                Export to Excel
            </a>
        </div>
        <p class="text-muted mb-3" style="font-size: 0.95rem;">
            This report provides an overview of how different companies are using various features on the platform. The usage percentage for each feature is calculated by comparing each company's usage count with the highest usage of that specific feature across all companies.
        </p>


        @if(count($report) === 0)
            <div class="alert alert-warning">No usage data available.</div>
        @else
        <ul class="nav nav-tabs" id="featureTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="table-tab" data-bs-toggle="tab" data-bs-target="#table-view" type="button" role="tab">
                    Progress-bar View
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="card-tab" data-bs-toggle="tab" data-bs-target="#card-view" type="button" role="tab">
                    Table View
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
                <div class="accordion" id="companyAccordion">
                    @foreach($report as $index => $company)
                        @php
                            $accordionId = 'company-' . $company['company_id'];
                        @endphp
                
                        <div class="accordion-item mb-2">
                            <h2 class="accordion-header" id="heading-{{ $accordionId }}">
                                <button
                                    class="accordion-button collapsed accordion-toggle-btn"
                                    type="button"
                                    data-target="#collapse-{{ $accordionId }}"
                                    aria-expanded="false"
                                    aria-controls="collapse-{{ $accordionId }}">
                                    {{ $company['company_name'] }}
                                </button>
                            </h2>
                
                            <div
                                id="collapse-{{ $accordionId }}"
                                class="accordion-collapse collapse"
                                aria-labelledby="heading-{{ $accordionId }}">
                                <div class="accordion-body">
                                    @foreach($features as $feature)
                                        @php
                                            $label = $feature['label'];
                                            $count = $company[$label.'_count'] ?? 0;
                                            $percent = $company[$label.'_percent'] ?? 0;
                                        @endphp
                                        <div class="mb-3">
                                            <strong>{{ ucfirst(str_replace('_', ' ', $label)) }}:</strong> {{ $count }} <small style="float: right;">{{ $percent }}%</small>
                                            <div class="progress mt-1">
                                                <div
                                                    class="progress-bar bg-info"
                                                    role="progressbar"
                                                    style="width: {{ $percent }}%;"
                                                    aria-valuenow="{{ $percent }}"
                                                    aria-valuemin="5"
                                                    aria-valuemax="100">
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
        
            <!-- Card View -->
            <div class="tab-pane fade" id="card-view" role="tabpanel">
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
        </div>
        @endif
    </div>
</div>
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Bundle JS (includes accordion functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function () {
        $('.show-hide-sidebar').click();
        $('body').addClass('sidebar-hidden');
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const buttons = document.querySelectorAll('.accordion-toggle-btn');
    
        buttons.forEach(button => {
            button.addEventListener('click', function () {
                const targetSelector = this.getAttribute('data-target');
                const target = document.querySelector(targetSelector);
                const isOpen = target.classList.contains('show');
    
                // Close all panels
                document.querySelectorAll('.accordion-collapse').forEach(panel => {
                    const collapse = bootstrap.Collapse.getInstance(panel) || new bootstrap.Collapse(panel, { toggle: false });
                    collapse.hide();
                });
    
                // Re-toggle the same if not open
                if (!isOpen) {
                    const collapse = bootstrap.Collapse.getInstance(target) || new bootstrap.Collapse(target, { toggle: false });
                    collapse.show();
    
                    // Update button styles
                    document.querySelectorAll('.accordion-toggle-btn').forEach(btn => btn.classList.add('collapsed'));
                    this.classList.remove('collapsed');
                } else {
                    this.classList.add('collapsed');
                }
            });
        });
    });
</script>
@endsection