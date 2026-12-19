@extends('layouts.app')
@section('title', 'Main Gate Security Monitoring')

@section('content')
<nav class="navbar navbar-expand navbar-emerald px-3 px-md-4 py-2 no-print">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h6 fw-bold">
            MAIN GATE SECURITY MONITORING | Pos Satpam Gerbang Utama
        </span>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="btn btn-link p-0 text-decoration-none small">Logout</button>
        </form>
    </div>
</nav>

<div class="container py-4">
    <div class="mx-auto" style="max-width: 960px;">
        <div class="card-dark p-4 mb-4">
            <h5 class="fw-bold mb-3">Active Approved Guest Clearance Journal</h5>

            <div class="row g-2 mb-3 no-print">
                <div class="col-md-7">
                    <form method="GET" action="{{ route('security.dashboard') }}" class="d-flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control form-control-dark form-control-sm"
                               placeholder="Search by Guest Name, NIK, or House Block...">
                        <button type="submit" class="btn btn-outline-emerald btn-sm px-3">Search</button>
                    </form>
                </div>
                <div class="col-md-5 text-md-end">
                    <button onclick="window.print()" class="btn btn-danger btn-sm px-3 me-1">
                        <i class="bi bi-file-pdf me-1"></i> Export PDF
                    </button>
                    <a href="{{ route('security.export.excel') }}" class="btn btn-emerald btn-sm px-3">
                        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-dark-custom table-bordered align-middle small mb-0">
                    <thead>
                        <tr style="background:#172920;">
                            <th>Gate ID</th>
                            <th>Visitor Name</th>
                            <th>Host Unit</th>
                            <th>Check-in Time</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                            <th>Token / Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($approvedGuests as $ag)
                            <tr>
                                <td>G-{{ str_pad($ag->guest_id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="fw-semibold">{{ $ag->guest_name }}</td>
                                <td>{{ $ag->resident->house_unit_no }}</td>
                                <td>{{ $ag->arrival_date->format('d/m/y H:i') }}</td>
                                <td>{{ $ag->departure_date->format('d/m/y H:i') }}</td>
                                <td>
                                    @if($ag->departure_date->isPast())
                                        <span class="badge bg-secondary">[EXPIRED]</span>
                                    @else
                                        <span class="badge bg-success">[ACTIVE]</span>
                                    @endif
                                </td>
                                <td>
                                    @if($ag->gate_checked_in)
                                        <span class="text-emerald fw-semibold">[Gate Opened]</span>
                                    @else
                                        <button type="button" class="btn btn-outline-emerald btn-sm py-0 px-2"
                                                onclick="document.getElementById('tokenInput').value='{{ $ag->approval_token }}'">
                                            Use Token
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted-custom py-3">Belum ada tamu yang disetujui (Approved).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- On-Site Gate Clearance -->
        <div class="card-dark p-4 no-print">
            <h6 class="fw-bold mb-1">
                <i class="bi bi-shield-check text-emerald me-1"></i> On-Site Gate Clearance & Physical KTP Matching
            </h6>
            <p class="text-emerald small mb-3">Scan Visitor QR Pass or enter approval token sent via WhatsApp to verify identity before raising the barrier gate.</p>

            <form method="POST" action="{{ route('security.verify.token') }}" class="row g-2 mb-3">
                @csrf
                <div class="col-md-8">
                    <input type="text" id="tokenInput" name="token"
                           class="form-control form-control-dark"
                           placeholder="Enter Token: WTR-98231-APPROVED" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-emerald w-100">Verify & Open Gate</button>
                </div>
            </form>

            @if(session('verify_success'))
                <div class="p-3 rounded small fw-semibold text-emerald" style="background:#0e1813; border:1px solid #58936e;">
                    ✓ {{ session('verify_success') }}
                </div>
            @endif

            @if(session('verify_error'))
                <div class="alert alert-danger small mb-0">
                    ✕ {{ session('verify_error') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection