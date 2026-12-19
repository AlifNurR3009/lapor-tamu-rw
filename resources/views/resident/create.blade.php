@extends('layouts.app')
@section('title', 'New Guest Report')

@section('content')
<nav class="navbar navbar-expand navbar-emerald px-3 px-md-4 py-2 no-print">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h6 fw-bold">
            LAPOR TAMU |
            <a href="{{ route('resident.report.create') }}" class="text-decoration-underline ms-2">New Report</a>
            <a href="{{ route('resident.history') }}" class="text-decoration-none ms-3">History</a>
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
    <div class="card-dark p-4 p-md-5 mx-auto" style="max-width: 880px;">
        <h4 class="fw-bold mb-1">Guest Overnight Stay Registration Form</h4>
        <p class="text-emerald small mb-4">Fill in visitor details. An automatic WhatsApp notification will be triggered upon submission.</p>

        @if($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('resident.report.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Guest Full Name *</label>
                    <input type="text" name="guest_name" value="{{ old('guest_name') }}" class="form-control form-control-dark" placeholder="Name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">NIK / Passport Number *</label>
                    <input type="text" name="id_card_number" value="{{ old('id_card_number') }}" class="form-control form-control-dark" placeholder="Passport Number" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Guest Phone Number (WhatsApp) *</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="form-control form-control-dark" placeholder="Phone" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Purpose of Visit *</label>
                    <input type="text" name="purpose" value="{{ old('purpose') }}" class="form-control form-control-dark" placeholder="Purpose" required>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Arrival Date & Time *</label>
                    <input type="datetime-local" name="arrival_date" value="{{ old('arrival_date', now()->format('Y-m-d\TH:i')) }}" class="form-control form-control-dark" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Departure Date *</label>
                    <input type="datetime-local" name="departure_date" value="{{ old('departure_date', now()->addDays(2)->format('Y-m-d\TH:i')) }}" class="form-control form-control-dark" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold">Upload Guest ID Card Photo (KTP / Passport) *</label>
                <div class="upload-zone" onclick="document.getElementById('id_photo').click()">
                    <i class="bi bi-card-image fs-3 text-emerald d-block mb-1"></i>
                    <span id="fileNameDisplay" class="small text-emerald">Click to browse ID photo (JPG, PNG, max 2MB)</span>
                    <input type="file" id="id_photo" name="id_photo" accept=".jpg,.jpeg,.png" class="d-none" required
                           onchange="document.getElementById('fileNameDisplay').textContent = 'Selected: ' + this.files[0].name">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('resident.history') }}" class="btn btn-outline-emerald px-4">Cancel</a>
                <button type="submit" class="btn btn-emerald px-4">
                    <i class="bi bi-whatsapp me-1"></i> Submit Report & Send WhatsApp Alert
                </button>
            </div>
        </form>
    </div>
</div>
@endsection