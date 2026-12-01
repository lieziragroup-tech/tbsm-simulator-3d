<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\Component;
use App\Models\HazardRule;
use App\Models\Scenario;
use App\Services\AttemptScoringService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SimulationApiController extends Controller
{
    // Cached master board data for ultra-low DB load under 50-100 concurrent student stress test
    public function boardMaster()
    {
        $payload = Cache::remember('tbsm_board_master_v1', 3600, function () {
            return [
                'components' => Component::with('terminals')->get(),
                'hazard_rules' => HazardRule::all(),
            ];
        });
        return response()->json($payload);
    }

    public function scenarioDetail(Scenario $scenario)
    {
        $payload = Cache::remember("tbsm_scenario_{$scenario->id}", 600, function () use ($scenario) {
            return [
                'id' => $scenario->id,
                'code' => $scenario->code,
                'mode' => $scenario->mode,
                'difficulty' => $scenario->difficulty,
                'title' => $scenario->title,
                'symptom_text' => $scenario->symptom_text,
                'hint_text' => $scenario->hint_text,
                'subsystem' => $scenario->subsystem->name,
                'initial_wires' => $scenario->wires()->where('wire_role', 'initial_fault')->get(['from_terminal_key as from', 'to_terminal_key as to', 'wire_color_hex as hex']),
            ];
        });
        return response()->json($payload);
    }

    public function submitAttempt(Request $request, AttemptScoringService $scorer)
    {
        $data = $request->validate([
            'scenario_id' => ['required', 'exists:scenarios,id'],
            'wires' => ['required', 'array'],
            'hazard_log' => ['nullable', 'array'],
            'duration_sec' => ['nullable', 'integer', 'min:0'],
            'hint_used' => ['nullable', 'boolean'],
        ]);

        $scenario = Scenario::findOrFail($data['scenario_id']);
        $eval = $scorer->evaluate($scenario, $data['wires'], $data['hazard_log'] ?? [], (bool) ($data['hint_used'] ?? false));

        $attempt = Attempt::create([
            'user_id' => $request->user()->id,
            'scenario_id' => $scenario->id,
            'submitted_wires_json' => $data['wires'],
            'hazard_log_json' => $data['hazard_log'] ?? [],
            'score' => $eval['score'],
            'duration_sec' => $data['duration_sec'] ?? 0,
            'hint_used' => (bool) ($data['hint_used'] ?? false),
        ]);

        return response()->json([
            'attempt_id' => $attempt->id,
            'evaluation' => $eval,
        ]);
    }
}
