<style>
    .reports-container {
        font-family: 'Inter', sans-serif;
    }
    .report-main-card {
        border: none;
        box-shadow: none;
        background: transparent;
    }
    .report-patient-header {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        border: 1px solid #edf2f7;
        margin-bottom: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }
    .report-patient-title {
        color: #0b5c56;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .report-order-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .report-order-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .report-order-header {
        background: #f8fafc;
        border-bottom: 1px solid #edf2f7;
        padding: 18px 24px;
    }
    .bill-badge {
        background: #e6fffa;
        color: #0b5c56;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.9rem;
        border: 1px solid #b2f5ea;
    }
    .report-btn-print {
        background-color: #0b5c56;
        border-color: #0b5c56;
        color: #fff;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .report-btn-print:hover {
        background-color: #08433e;
        border-color: #08433e;
        color: #fff;
    }
    .report-btn-download-all {
        background-color: #e2f9f5;
        border-color: #b2f5ea;
        color: #0b5c56;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .report-btn-download-all:hover {
        background-color: #0b5c56;
        color: #fff;
    }
    .report-table {
        margin-bottom: 0;
    }
    .report-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        padding: 14px 20px;
        border-bottom: 2px solid #e2e8f0;
    }
    .report-table td {
        padding: 16px 20px;
        color: #334155;
        font-size: 0.95rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .badge-status-approved {
        background-color: #d1fae5;
        color: #065f46;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
    }
    .report-action-btn-view {
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 5px 12px;
        transition: all 0.2s;
    }
    .report-action-btn-view:hover {
        background: #e2e8f0;
        color: #1e293b;
    }
    .report-action-btn-down {
        background: #0b5c56;
        color: #fff;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        transition: all 0.2s;
    }
    .report-action-btn-down:hover {
        background: #08433e;
        color: #fff;
    }
</style>

<div class="card report-main-card reports-container">
    <div class="card-body p-0">
        @if(isset($isAll) && $isAll)
            <div class="report-patient-header">
                <h4 class="report-patient-title"><i class="fa-solid fa-users me-2"></i> All Family Reports</h4>
                <p class="text-muted mb-0">Showing combined health records for all members</p>
            </div>
        @else
            <div class="report-patient-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="report-patient-title"><i class="fa-solid fa-circle-user me-2"></i> {{ $patient->first_name }} {{ $patient->last_name }}</h4>
                    <p class="text-muted mb-0">Personal Health Dossier</p>
                </div>
                <div class="text-md-end">
                    <span class="badge bg-secondary px-3 py-2" style="font-size: 0.9rem; border-radius: 8px;">UHID: {{ $patient->uhid }}</span>
                </div>
            </div>
        @endif

        @foreach($reports->groupBy('order_id') as $orderId => $orderReports)
            @php
                $orderInfo = $orderReports->first();
            @endphp

            <div class="report-order-card">
                <div class="report-order-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="bill-badge">Bill: {{ $orderId }}</span>
                        <span class="text-secondary ms-2" style="font-size: 0.9rem;">
                            Patient: <strong>{{ $orderInfo->patient_name ?? 'N/A' }}</strong>
                        </span>
                        
                        <a href="{{ route('patient.booking.printReport', ['order_id' => $orderId ?: '0']) }}" 
                           target="_blank" 
                           class="btn btn-sm report-btn-print">
                            <i class="fas fa-print me-1"></i> Print Report
                        </a>

                        @php
                            $downloadUrl = '#';
                            foreach($orderReports as $rep) {
                                if($rep->final_report_url && $rep->final_report_url !== '#') {
                                    $downloadUrl = $rep->final_report_url;
                                    break;
                                }
                            }
                        @endphp
                        @if($downloadUrl !== '#')
                            <a href="{{ $downloadUrl }}" 
                               download 
                               class="btn btn-sm report-btn-download-all">
                                <i class="fas fa-download me-1"></i> Download PDF
                            </a>
                        @endif
                    </div>
                    <div class="text-secondary" style="font-size: 0.9rem; font-weight: 500;">
                        <i class="fa-regular fa-clock me-1 text-primary"></i> {{ \Carbon\Carbon::parse($orderInfo->created_at)->format('d M Y, h:i A') }}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table report-table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Test Name</th>
                                <th>Department</th>
                                <th>Type</th>
                                <th class="text-center">Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderReports as $index => $report)
                                <tr>
                                    <td class="text-muted" style="width: 50px;">{{ $index + 1 }}</td>
                                    <td style="font-weight: 600; color: #1e293b;">{{ $report->test_name }}</td>
                                    <td class="text-muted">{{ $report->department_name }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.8rem;">
                                            {{ ucfirst($report->type) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-status-approved">
                                            <i class="fa-solid fa-circle-check me-1"></i> {{ $report->report_status ?? 'Approved' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex flex-wrap justify-content-end gap-2">
                                            <a href="{{ $report->final_report_url }}"
                                               target="_blank"
                                               class="btn btn-sm report-action-btn-view">
                                                <i class="fa-regular fa-eye me-1"></i> View
                                            </a>
                                            @if($report->final_report_url && $report->final_report_url !== '#')
                                                <a href="{{ $report->final_report_url }}"
                                                   download
                                                   class="btn btn-sm report-action-btn-down">
                                                    <i class="fa-solid fa-download me-1"></i> Download
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
</div>
