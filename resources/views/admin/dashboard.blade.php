@extends('layouts.app')
@section('title', 'Admin RW Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row min-vh-100">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 p-3 d-flex flex-column justify-content-between" style="background-color: #8ba897; color: #0b1410;">
            <div>
                <h6 class="fw-bold mb-3 mt-2">ADMIN PANEL</h6>
                <div class="nav flex-column nav-pills gap-1" id="adminTabs" role="tablist">
                    <button class="nav-link active text-start fw-semibold" style="color:#0b1410;" data-bs-toggle="pill" data-bs-target="#tab-dashboard" type="button">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </button>
                    <button class="nav-link text-start fw-semibold" style="color:#0b1410;" data-bs-toggle="pill" data-bs-target="#tab-residents" type="button">
                        <i class="bi bi-people me-2"></i> Resident Accounts
                    </button>
                    <button class="nav-link text-start fw-semibold" style="color:#0b1410;" data-bs-toggle="pill" data-bs-target="#tab-logs" type="button">
                        <i class="bi bi-whatsapp me-2"></i> WhatsApp Logs
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-dark btn-sm w-100">
                    <i class="bi bi-box-arrow-left me-1"></i> Logout
                </button>
            </form>
        </div>

        <!-- Main Workspace -->
        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom" style="border-color:#2d4a3a !important;">
                <h5 class="fw-bold mb-0">Community Oversight Dashboard (RW 05)</h5>
                <span class="badge bg-success">Logged in: {{ Auth::user()->name }}</span>
            </div>

            @if(session('success'))
                <div class="alert alert-success small">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif

            <div class="tab-content">
                <!-- TAB 1: DASHBOARD & APPROVAL QUEUE -->
                <div class="tab-pane fade show active" id="tab-dashboard">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card-dark p-3 text-center">
                                <div class="small text-muted-custom">Active Guests</div>
                                <div class="fs-4 fw-bold text-emerald">{{ $activeGuestsCount }} Persons</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-dark p-3 text-center" style="border-color: #d97706;">
                                <div class="small text-muted-custom">Pending Approval</div>
                                <div class="fs-4 fw-bold text-warning">{{ $pendingGuests->count() }} Submissions</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card-dark p-3 text-center">
                                <div class="small text-muted-custom">WhatsApp Status</div>
                                <div class="fs-5 fw-bold text-emerald">
                                    {{ env('FONNTE_TOKEN') ? 'Gateway Connected' : 'Simulation Mode Ready' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-dark p-4 mb-4">
                        <h6 class="fw-bold mb-3">Pending Guest Verification Queue</h6>
                        <div class="table-responsive">
                            <table class="table table-dark-custom table-bordered align-middle small mb-0">
                                <thead>
                                    <tr style="background:#172920;">
                                        <th>Host Resident</th>
                                        <th>Guest Name</th>
                                        <th>Arrival</th>
                                        <th>ID Photo</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendingGuests as $pg)
                                        <tr>
                                            <td>{{ $pg->resident->name }} ({{ $pg->resident->house_unit_no }})</td>
                                            <td class="fw-semibold">{{ $pg->guest_name }} <br><span class="text-muted-custom">NIK: {{ $pg->id_card_number }}</span></td>
                                            <td>{{ $pg->arrival_date->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <button type="button" class="btn btn-outline-emerald btn-sm" data-bs-toggle="modal" data-bs-target="#ktpModal{{ $pg->guest_id }}">
                                                    [View KTP.jpg]
                                                </button>
                                                <!-- Modal KTP -->
                                                <div class="modal fade" id="ktpModal{{ $pg->guest_id }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content card-dark">
                                                            <div class="modal-header border-secondary">
                                                                <h6 class="modal-title">ID Card: {{ $pg->guest_name }}</h6>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <img src="{{ asset('storage/' . $pg->id_photo_path) }}" class="img-fluid rounded" alt="KTP Preview">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <form method="POST" action="{{ route('admin.guests.status', $pg->guest_id) }}">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Approved">
                                                        <button type="submit" class="btn btn-success btn-sm">[✓ Approve]</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.guests.status', $pg->guest_id) }}">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Rejected">
                                                        <button type="submit" class="btn btn-danger btn-sm">[✕ Reject]</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted-custom py-3">Empty</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Auto-Generated WhatsApp Template Preview -->
                    <div class="card-dark p-4">
                        <h6 class="fw-bold text-emerald mb-3">
                            <i class="bi bi-chat-dots me-1"></i> Auto-Generated WhatsApp Template Preview
                        </h6>
                        <div class="p-3 rounded small mb-3 font-monospace" style="background:#0e1813; border:1px solid #2d4a3a;">
                            @if($latestPending)
                                [LAPOR TAMU RW 05]<br>
                                Pemberitahuan: Warga {{ $latestPending->resident->name }} ({{ $latestPending->resident->house_unit_no }}) telah mendaftarkan tamu {{ $latestPending->guest_name }} (NIK: {{ $latestPending->id_card_number }}) untuk menginap.<br><br>
                                Klik tautan di bawah untuk validasi cepat:<br>
                                <span class="text-emerald">👉 {{ url('/quick-verify/' . $latestPending->approval_token . '?action=Approved') }}</span>
                            @else
                                [LAPOR TAMU RW 05]<br>
                                Pemberitahuan: Warga Alif (Block B-12) telah mendaftarkan tamu Budi Santoso (NIK: 327501XXX) untuk menginap.<br><br>
                                Klik tautan di bawah untuk validasi cepat:<br>
                                <span class="text-emerald">👉 {{ url('/quick-verify/WTR-98231-APPROVED?action=Approved') }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('admin.test.broadcast') }}">
                            @csrf
                            <button type="submit" class="btn btn-emerald btn-sm px-3 py-2">
                                Test Trigger WhatsApp Broadcast
                            </button>
                        </form>
                    </div>
                </div>

                <!-- TAB 2: CLOSED-LOOP RESIDENT ACCOUNTS -->
                <div class="tab-pane fade" id="tab-residents">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            <div class="card-dark p-4">
                                <h6 class="fw-bold text-emerald mb-3">+ Register Verified Resident / Guard</h6>
                                <form method="POST" action="{{ route('admin.users.store') }}">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label small">Full Name</label>
                                        <input type="text" name="name" class="form-control form-control-dark form-control-sm" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Email Address</label>
                                        <input type="email" name="email" class="form-control form-control-dark form-control-sm" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">WhatsApp Number</label>
                                        <input type="text" name="phone_number" class="form-control form-control-dark form-control-sm" placeholder="0812..." required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">House Block / Post</label>
                                        <input type="text" name="house_unit_no" class="form-control form-control-dark form-control-sm" placeholder="Block C-05" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Role</label>
                                        <select name="role" class="form-select form-select-dark form-select-sm">
                                            <option value="Resident">Resident (Warga)</option>
                                            <option value="Security">Security (Satpam)</option>
                                            <option value="Admin">Admin (Pengurus RW)</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small">Initial Password</label>
                                        <input type="text" name="password" value="password123" class="form-control form-control-dark form-control-sm" required>
                                    </div>
                                    <button type="submit" class="btn btn-emerald btn-sm w-100">Create Account</button>
                                </form>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card-dark p-4">
                                <h6 class="fw-bold mb-3">Registered Closed-Loop Accounts</h6>
                                <div class="table-responsive">
                                    <table class="table table-dark-custom table-bordered small mb-0">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Unit / Post</th>
                                                <th>WhatsApp</th>
                                                <th>Role</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($allResidents as $u)
                                                <tr>
                                                    <td>{{ $u->name }}<br><span class="text-muted-custom">{{ $u->email }}</span></td>
                                                    <td>{{ $u->house_unit_no }}</td>
                                                    <td>{{ $u->phone_number }}</td>
                                                    <td><span class="badge bg-secondary">{{ $u->role }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: WHATSAPP LOGS -->
                <div class="tab-pane fade" id="tab-logs">
                    <div class="card-dark p-4">
                        <h6 class="fw-bold mb-3">WhatsApp Gateway Dispatch Logs (`notifications` table)</h6>
                        <div class="table-responsive">
                            <table class="table table-dark-custom table-bordered small mb-0">
                                <thead>
                                    <tr>
                                        <th>Sent At</th>
                                        <th>Recipient</th>
                                        <th>Status</th>
                                        <th>Message Payload</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($waLogs as $log)
                                        <tr>
                                            <td>{{ $log->sent_at }}</td>
                                            <td>{{ $log->recipient_phone }}</td>
                                            <td><span class="badge bg-success">{{ $log->dispatch_status }}</span></td>
                                            <td>{{ Str::limit($log->message_payload, 95) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted-custom py-3">Belum ada log pengiriman WhatsApp.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection