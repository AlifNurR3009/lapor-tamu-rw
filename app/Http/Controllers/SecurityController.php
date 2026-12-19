<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Guest::with('resident')->where('status', 'Approved');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('guest_name', 'like', "%{$s}%")
                  ->orWhere('id_card_number', 'like', "%{$s}%")
                  ->orWhereHas('resident', function ($r) use ($s) {
                      $r->where('house_unit_no', 'like', "%{$s}%");
                  });
            });
        }

        $approvedGuests = $query->orderByDesc('arrival_date')->get();
        return view('security.dashboard', compact('approvedGuests'));
    }

    public function verifyToken(Request $request)
    {
        $request->validate(['token' => 'required|string']);
        $token = trim($request->token);

        $guest = Guest::with('resident')
            ->where('approval_token', $token)
            ->where('status', 'Approved')
            ->first();

        if (!$guest) {
            return back()->with('verify_error', "TOKEN INVALID / NOT APPROVED: Token '{$token}' tidak ditemukan atau belum disetujui RW.");
        }

        $guest->update(['gate_checked_in' => true]);

        return back()->with('verify_success', "MATCH CONFIRMED: Host resident {$guest->resident->name} ({$guest->resident->house_unit_no}) confirmed overnight stay for {$guest->guest_name} (NIK: {$guest->id_card_number}).");
    }

    public function exportExcel()
    {
        $guests = Guest::with('resident')->where('status', 'Approved')->orderByDesc('arrival_date')->get();
        $filename = 'Guest_Clearance_Log_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($guests) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM agar rapi di Excel
            fputcsv($file, ['Gate ID', 'Visitor Name', 'NIK/Passport', 'Host Resident', 'House Unit', 'Check-in Time', 'Expiry Date', 'Approval Token', 'Gate Status']);

            foreach ($guests as $g) {
                fputcsv($file, [
                    'G-' . str_pad($g->guest_id, 3, '0', STR_PAD_LEFT),
                    $g->guest_name,
                    "'" . $g->id_card_number,
                    $g->resident->name,
                    $g->resident->house_unit_no,
                    $g->arrival_date->format('d/m/Y H:i'),
                    $g->departure_date->format('d/m/Y H:i'),
                    $g->approval_token,
                    $g->gate_checked_in ? 'GATE OPENED' : 'APPROVED / WAITING',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}