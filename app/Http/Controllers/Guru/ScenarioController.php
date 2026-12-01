<?php
namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Scenario;
use App\Models\Subsystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ScenarioController extends Controller
{
    public function index()
    {
        $scenarios = Scenario::with('subsystem')->withAvg('attempts', 'score')->orderBy('code')->get();
        $subsystems = Subsystem::orderBy('sort_order')->get();
        $recentAttempts = Attempt::with(['user', 'scenario'])->latest()->limit(25)->get();
        return view('guru.dashboard', compact('scenarios', 'subsystems', 'recentAttempts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:16', 'unique:scenarios,code'],
            'subsystem_id' => ['required', 'exists:subsystems,id'],
            'mode' => ['required', 'in:build,troubleshoot'],
            'difficulty' => ['required', 'integer', 'between:1,3'],
            'title' => ['required', 'string', 'max:160'],
            'symptom_text' => ['required', 'string'],
            'hint_text' => ['nullable', 'string'],
        ]);
        $data['created_by'] = $request->user()->id;
        Scenario::create($data);
        Cache::forget('tbsm_board_master_v1');
        return redirect()->route('guru.dashboard')->with('status', 'Skenario berhasil ditambahkan.');
    }

    public function exportCsv()
    {
        $attempts = Attempt::with(['user', 'scenario.subsystem'])->latest()->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="rekap-nilai-tbsm-smk-semesta.csv"',
        ];
        return response()->stream(function () use ($attempts) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['NIS', 'Nama Siswa', 'Kelas', 'Kode Skenario', 'Judul', 'Subsistem', 'Skor', 'Durasi (dtk)', 'Tanggal']);
            foreach ($attempts as $a) {
                fputcsv($out, [
                    $a->user->nis_nip, $a->user->name, $a->user->class_name,
                    $a->scenario->code, $a->scenario->title, $a->scenario->subsystem->name,
                    $a->score, $a->duration_sec, $a->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }
}
