<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResidentController extends Controller
{
    public function create()
    {
        return view('resident.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'id_card_number' => 'required|string|max:50',
            'phone_number' => 'required|string|max:20',
            'purpose' => 'required|string',
            'arrival_date' => 'required|date',
            'departure_date' => 'required|date|after_or_equal:arrival_date',
            'id_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $request->file('id_photo')->store('ktp_photos', 'public');
        $token = 'WTR-' . rand(10000, 99999) . '-APPROVED';

        $guest = Guest::create([
            'user_id' => Auth::id(),
            'guest_name' => $request->guest_name,
            'id_card_number' => $request->id_card_number,
            'phone_number' => $request->phone_number,
            'purpose' => $request->purpose,
            'arrival_date' => $request->arrival_date,
            'departure_date' => $request->departure_date,
            'id_photo_path' => $photoPath,
            'approval_token' => $token,
            'status' => 'Pending',
        ]);

        $adminPhone = env('ADMIN_RW_PHONE', '081200000001');
        $approveUrl = url("/quick-verify/{$token}?action=Approved");
        $msg = "[LAPOR TAMU RW 05]\n"
             . "Pemberitahuan: Warga " . Auth::user()->name . " (" . Auth::user()->house_unit_no . ") telah mendaftarkan tamu "
             . "{$guest->guest_name} (NIK: {$guest->id_card_number}) untuk menginap.\n\n"
             . "Klik tautan untuk validasi cepat:\n👉 {$approveUrl}";

        WhatsAppService::send($adminPhone, $msg, $guest->guest_id);

        return redirect()->route('resident.history')->with('success', 'Laporan tamu berhasil dikirim & notifikasi WhatsApp telah ditembakkan ke Ketua RT/RW!');
    }

    public function history(Request $request)
    {
        $guests = Guest::where('user_id', Auth::id())->orderByDesc('created_at')->get();

        $selectedPass = null;
        if ($request->filled('pass_id')) {
            $selectedPass = $guests->where('guest_id', $request->pass_id)->where('status', 'Approved')->first();
        }
        if (!$selectedPass) {
            $selectedPass = $guests->where('status', 'Approved')->first();
        }

        return view('resident.history', compact('guests', 'selectedPass'));
    }
}