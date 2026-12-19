@extends('layouts.app')
@section('title', 'My Guest Reporting History')

@section('content')
<nav class="navbar navbar-expand navbar-emerald px-3 px-md-4 py-2 no-print">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h6 fw-bold">
            LAPOR TAMU |
            <a href="{{ route('resident.report.create') }}" class="text-decoration-none ms-2">+ New Report</a>
            <a href="{{ route('resident.history') }}" class="text-decoration-underline ms-3">My History</a>
        </span>
        <div class="d-flex align-items-center gap-3">
            <span class="small">({{ Auth::user()->house_unit_no ?? 'Resident' }})</span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-decoration-none small">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="mx-auto" style="max-width: 920px;">
        @if(session('success'))
            <div class="alert alert-success small no-print">{{ session('success') }}</div>
        @endif

        <div class="card-dark p-4 mb-4 no-print">
            <h5 class="fw-bold mb-3">My Guest Reporting History</h5>
            <div class="table-responsive">
                <table class="table table-dark-custom table-bordered align-middle small mb-0">
                    <thead>
                        <tr style="background:#172920;">
                            <th>Date</th>
                            <th>Guest Name</th>
                            <th>Purpose</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $g)
                            <tr>
                                <td>{{ $g->arrival_date->format('d/m/y') }}</td>
                                <td class="fw-semibold">{{ $g->guest_name }}</td>
                                <td>{{ $g->purpose }}</td>
                                <td>{{ max(1, $g->arrival_date->diffInDays($g->departure_date)) }} Day(s)</td>
                                <td>
                                    @if($g->status === 'Approved')
                                        <span class="badge bg-success">[APPROVED]</span>
                                    @elseif($g->status === 'Rejected')
                                        <span class="badge bg-danger">[REJECTED]</span>
                                    @else
                                        <span class="badge bg-warning text-dark">[PENDING]</span>
                                    @endif
                                </td>
                                <td>
                                    @if($g->status === 'Approved')
                                        <a href="{{ route('resident.history', ['pass_id' => $g->guest_id]) }}" class="text-emerald text-decoration-none fw-semibold">[View QR]</a>
                                    @else
                                        <span class="text-muted-custom">[Awaiting RW]</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted-custom py-3">Belum ada riwayat laporan tamu. Klik "+ New Report" untuk mendaftarkan tamu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($selectedPass)
            <div class="card-dark p-4" style="border: 2px solid #58936e;">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h5 class="fw-bold text-emerald mb-0">
                        <i class="bi bi-patch-check-fill me-1"></i> DIGITAL GUEST CLEARANCE RECEIPT
                    </h5>
                    <span class="badge bg-success px-3 py-2">STATUS: VERIFIED & APPROVED</span>
                </div>

                <div class="row align-items-center g-3">
                    <div class="col-md-8 small lh-lg">
                        <div><strong>Guest Name :</strong> {{ $selectedPass->guest_name }} (NIK: {{ $selectedPass->id_card_number }})</div>
                        <div><strong>Host Resident :</strong> {{ Auth::user()->name }} ({{ Auth::user()->house_unit_no }} / {{ Auth::user()->phone_number }})</div>
                        <div><strong>Access Validity :</strong> {{ $selectedPass->arrival_date->format('d F Y (H:i)') }} s/d {{ $selectedPass->departure_date->format('d F Y (H:i)') }}</div>
                        <div><strong>Approval Token :</strong> <span class="text-emerald fw-bold">{{ $selectedPass->approval_token }}</span> (Signed via WhatsApp)</div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="d-inline-block p-3 bg-white rounded">
                            <div id="qrcode"></div>
                        </div>
                        <div class="small text-muted-custom mt-1">Scan at Main Gate</div>
                    </div>
                </div>

                <div class="mt-4 no-print">
                    <button onclick="window.print()" class="btn btn-light btn-sm fw-semibold px-3 py-2">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF Pass
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
@if($selectedPass)
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: "{{ $selectedPass->approval_token }}",
        width: 110,
        height: 110
    });
</script>
@endif
@endpush