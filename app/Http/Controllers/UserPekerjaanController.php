<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class UserPekerjaanController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->pekerjaan();

        // Filter berdasarkan search (nama pekerjaan)
        if ($request->filled('search')) {
            $query->where('pekerjaan', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan tipe
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan status deadline
        if ($request->filled('deadline')) {
            $pekerjaanIds = [];
            $allPekerjaan = $request->user()->pekerjaan()->get();

            foreach ($allPekerjaan as $p) {

                $deadline = null;

                // HITUNG NEXT DEADLINE BERDASARKAN MODE
                if ($p->deadline_mode == 'manual' && $p->deadline_date) {
                    $deadline = Carbon::parse($p->deadline_date);
                }

                if ($p->deadline_mode == 'weekly' && $p->deadline_weekday !== null) {
                    $deadline = Carbon::now()->next($p->deadline_weekday);
                }

                if ($p->deadline_mode == 'monthly' && $p->deadline_day) {
                    $deadline = Carbon::now()->day($p->deadline_day);

                    if ($deadline->isPast()) {
                        $deadline->addMonth();
                    }
                }

                if ($p->deadline_mode == 'yearly' && $p->deadline_month && $p->deadline_day) {
                    $deadline = Carbon::create(
                        Carbon::now()->year,
                        $p->deadline_month,
                        $p->deadline_day
                    );

                    if ($deadline->isPast()) {
                        $deadline->addYear();
                    }
                }

                $today = now()->startOfDay();
                $deadline = $deadline ? $deadline->startOfDay() : null;

                if (!$deadline) {
                    if ($request->deadline == 'tanpa_deadline') {
                        $pekerjaanIds[] = $p->id;
                    }
                    continue;
                }

                $daysUntil = $today->diffInDays($deadline, false);

                if ($request->deadline == 'hari_ini' && $daysUntil == 0) {
                    $pekerjaanIds[] = $p->id;
                } elseif ($request->deadline == 'mendekati' && $daysUntil > 0 && $daysUntil <= 3) {
                    $pekerjaanIds[] = $p->id;
                } elseif ($request->deadline == 'terlambat' && $daysUntil < 0) {
                    $pekerjaanIds[] = $p->id;
                }
            }

            if (!empty($pekerjaanIds)) {
                $query->whereIn('id', $pekerjaanIds);
            } else {
                // Jika tidak ada yang cocok, kembalikan hasil kosong
                $query->whereRaw('1 = 0');
            }
        }

        // Filter berdasarkan tutorial
        if ($request->filled('tutorial')) {
            if ($request->tutorial == 'ada') {
                $query->whereJsonLength('tutorial', '>', 0);
            } elseif ($request->tutorial == 'tidak_ada') {
                $query->whereJsonLength('tutorial', '=', 0);
            }
        }

        // Urutkan berdasarkan yang terbaru
        $pekerjaan = $query->latest()->get();

        // Jika request AJAX, kembalikan hanya bagian tabel
        if ($request->ajax()) {
            return view('user.dashboard', compact('pekerjaan'))->fragment('tableContainer');
        }

        return view('user.dashboard', compact('pekerjaan'));
    }

    public function create()
    {
        return view('user.pekerjaan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pekerjaan_nama' => 'required|array',
            'pekerjaan_nama.*' => 'required|string',

            'link_pekerjaan' => 'nullable|array',
            'link_pekerjaan.*' => 'nullable|url',

            'tutorial_nama' => 'nullable|array',
            'tutorial_nama.*' => 'nullable|string',

            'tutorial_link' => 'nullable|array',
            'tutorial_link.*' => 'nullable|url',

            'type' => 'required|in:rutin,non_rutin,lainnya',
            'status' => 'nullable|in:progress,not_yet,finish',

            'deadline_mode' => 'nullable|in:manual,weekly,monthly,yearly',

            'deadline_date' => 'nullable|date',
            'deadline_weekday' => 'nullable|integer|min:0|max:6',
            'deadline_day' => 'nullable|integer|min:1|max:31',
            'deadline_month' => 'nullable|integer|min:1|max:12',
            'deadline_year_day' => 'nullable|integer|min:1|max:31',

            'catatan' => 'nullable|string',
        ]);

        // gabungkan pekerjaan nama + link
        $pekerjaan = [];

        foreach ($request->pekerjaan_nama as $i => $nama) {

            if ($nama) { // jangan simpan kosong

                $pekerjaan[] = [
                    'nama' => $nama,
                    'link' => $request->link_pekerjaan[$i] ?? null
                ];
            }
        }

        $data['pekerjaan'] = $pekerjaan; // JANGAN json_encode

        // gabungkan tutorial nama + link
        $tutorialList = [];

        if ($request->tutorial_nama) {
            foreach ($request->tutorial_nama as $i => $nama) {
                $tutorialList[] = [
                    'nama' => $nama,
                    'link' => $request->tutorial_link[$i] ?? null
                ];
            }
        }

        $data['pekerjaan'] = $pekerjaan;
        $data['tutorial'] = $tutorialList;

        $request->user()->pekerjaan()->create($data);

        return redirect()->route('pekerjaan.index');
    }

    public function edit(Request $request, $id)
    {
        $pekerjaan = $request->user()->pekerjaan()->findOrFail($id);
        return view('user.pekerjaan.edit', compact('pekerjaan'));
    }

    public function update(Request $request, $id)
    {
        $pekerjaan = $request->user()
            ->pekerjaan()
            ->findOrFail($id);

        $data = $request->validate([
            'pekerjaan_nama' => 'required|array',
            'pekerjaan_nama.*' => 'required|string',

            'link_pekerjaan' => 'nullable|array',
            'link_pekerjaan.*' => 'nullable|url',

            'type' => 'required|in:rutin,non_rutin,lainnya',
            'status' => 'nullable|in:progress,not_yet,finish',

            'deadline_mode' => 'nullable|in:manual,weekly,monthly,yearly',

            'deadline_date' => 'nullable|date',
            'deadline_weekday' => 'nullable|integer|min:0|max:6',
            'deadline_day' => 'nullable|integer|min:1|max:31',
            'deadline_month' => 'nullable|integer|min:1|max:12',
            'deadline_year_day' => 'nullable|integer|min:1|max:31',

            'tutorial_nama' => 'nullable|array',
            'tutorial_nama.*' => 'nullable|string',

            'tutorial_link' => 'nullable|array',
            'tutorial_link.*' => 'nullable|url',

            'catatan' => 'nullable|string',
        ]);

        // pekerjaan
        $pekerjaanList = [];

        foreach ($request->pekerjaan_nama as $i => $nama) {
            if ($nama) {
                $pekerjaanList[] = [
                    'nama' => $nama,
                    'link' => $request->link_pekerjaan[$i] ?? null
                ];
            }
        }

        // tutorial
        $tutorialList = [];

        if ($request->tutorial_nama) {
            foreach ($request->tutorial_nama as $i => $nama) {
                if ($nama) {
                    $tutorialList[] = [
                        'nama' => $nama,
                        'link' => $request->tutorial_link[$i] ?? null
                    ];
                }
            }
        }

        $data['pekerjaan'] = $pekerjaanList;
        $data['tutorial'] = $tutorialList;

        $pekerjaan->update($data);

        return redirect()->route('pekerjaan.index');
    }

    public function destroy(Request $request, $id)
    {
        $pekerjaan = $request->user()
            ->pekerjaan()
            ->findOrFail($id);

        $pekerjaan->delete();

        return back()->with('success', 'Pekerjaan berhasil dihapus');
    }
}
