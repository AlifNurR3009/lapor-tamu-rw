<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\NotificationLog;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $activeGuestsCount = Guest::where('status', 'Approved')
            ->where('departure_date', '>=', now())
            ->count();

        $pendingGuests = Guest::with('resident')
            ->where('status', 'Pending')
            ->orderByDesc('created_at')
            ->get();

        $allResidents = User::orderBy('role')->get();
        $waLogs = NotificationLog::with('guest')->orderByDesc('sent_at')->take(15)->get();
        $latestPending = $pendingGuests->first();

        return view('admin.dashboard', compact(
            'activeGuestsCount', 'pendingGuests', 'allResidents', 'waLogs', 'latestPending'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Approved,Rejected']);
        $guest = Guest::with('resident')->findOrFail($id);
        $guest->update(['status' => $request->status]);

        $statusText = $request->status === 'Approved' ? 'DISETUJUI (APPROVED)' : 'DITOLAK (REJECTED)';
        $msg = "[LAPOR TAMU RW 05 - STATUS UPDATE]\n"
             . "Halo {$guest->resident->name}, laporan tamu atas nama {$guest->guest_name} telah {$statusText} oleh Pengurus RW.\n"
             . ($request->status === 'Approved' ? "Token Izin Gerbang: {$guest->approval_token}" : "Silakan hubungi pengurus RW untuk info lanjut.");

        WhatsAppService::send($guest->resident->phone_number, $msg, $guest->guest_id);

        return back()->with('success', "Status tamu {$guest->guest_name} diperbarui menjadi {$request->status} & WA terkirim ke warga.");
    }

    public function quickVerify(Request $request, $token)
    {
        $action = in_array($request->query('action'), ['Approved', 'Rejected']) ? $request->query('action') : 'Approved';
        $guest = Guest::with('resident')->where('approval_token', $token)->firstOrFail();
        $guest->update(['status' => $action]);

        $msg = "[LAPOR TAMU RW 05 - QUICK APPROVAL]\n"
             . "Laporan tamu {$guest->guest_name} telah {$action} oleh Admin RW. Token: {$guest->approval_token}";
        WhatsAppService::send($guest->resident->phone_number, $msg, $guest->guest_id);

        return redirect()->route('login')->with('success', "Quick Verification Berhasil: Tamu {$guest->guest_name} berstatus {$action}.");
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:20|unique:users,phone_number',
            'house_unit_no' => 'required|string|max:50',
            'role' => 'required|in:Resident,Admin,Security',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'house_unit_no' => $request->house_unit_no,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Akun warga/petugas baru berhasil didaftarkan ke sistem Closed-Loop.');
    }

    public function testBroadcast()
    {
        $adminPhone = env('ADMIN_RW_PHONE', '081200000001');
        $msg = "[TEST BROADCAST - LAPOR TAMU RW 05]\nKoneksi API WhatsApp Gateway aktif dan siap digunakan pada " . now()->format('d M Y H:i');
        WhatsAppService::send($adminPhone, $msg, null);

        return back()->with('success', 'Test Trigger WhatsApp Broadcast berhasil dijalankan dan dicatat di WhatsApp Logs.');
    }
}