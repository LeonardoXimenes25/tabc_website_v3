<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Worship;
use App\Models\Fellowship;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $currentMonth = $request->input('month', now()->month);
        $currentYear = $request->input('year', now()->year);

        // Ambil semua worship dan fellowship sesuai bulan dan tahun, lengkap dengan relasi type
        $worships = Worship::with('type')
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->get();

        $fellowships = Fellowship::with('type')
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->get();

        // Gabungkan kedua koleksi
        $events = $worships->concat($fellowships)->sortBy('date');

        return view('schedules.index', compact('events', 'currentMonth', 'currentYear'));
    }

    public function show($type, $id)
    {
        if ($type === 'worship') {
            $event = Worship::with('type')->findOrFail($id);
        } elseif ($type === 'fellowship') {
            $event = Fellowship::with('type')->findOrFail($id);
        } else {
            abort(404, 'Tipe event tidak ditemukan.');
        }

        return view('schedules.show', compact('event', 'type'));
    }
}
