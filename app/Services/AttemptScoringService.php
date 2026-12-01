<?php
namespace App\Services;

use App\Models\Scenario;

class AttemptScoringService
{
    public function evaluate(Scenario $scenario, array $submittedWires, array $hazardLog, bool $hintUsed): array
    {
        $adj = [];
        // Equipotential internal busbar connections (HUB_POS & HUB_GND)
        $busbars = [
            ['HUB_POS:1', 'HUB_POS:2', 'HUB_POS:3'],
            ['HUB_GND:1', 'HUB_GND:2', 'HUB_GND:3'],
        ];
        foreach ($busbars as $bus) {
            foreach ($bus as $a) {
                foreach ($bus as $b) {
                    if ($a !== $b) {
                        $adj[$a][$b] = true;
                    }
                }
            }
        }

        foreach ($submittedWires as $w) {
            if (!empty($w['from']) && !empty($w['to'])) {
                $adj[$w['from']][$w['to']] = true;
                $adj[$w['to']][$w['from']] = true;
            }
        }

        $expected = $scenario->wires()->where('wire_role', 'expected')->get();
        $total = max(1, $expected->count());
        $matched = 0;
        $details = [];

        foreach ($expected as $exp) {
            $ok = $this->isConnected($adj, $exp->from_terminal_key, $exp->to_terminal_key);
            if ($ok) {
                $matched++;
            }
            $details[] = [
                'from' => $exp->from_terminal_key,
                'to' => $exp->to_terminal_key,
                'matched' => $ok,
            ];
        }

        $score = (int) round(($matched / $total) * 100);
        $hasCriticalHazard = collect($hazardLog)->contains(fn ($h) => in_array($h['severity'] ?? '', ['L3', 'L4', 'L5'], true));
        if ($hasCriticalHazard) {
            $score = max(0, $score - 25);
        }
        if ($hintUsed) {
            $score = max(0, $score - 5);
        }

        return [
            'score' => $score,
            'matched' => $matched,
            'total_expected' => $total,
            'critical_hazard' => $hasCriticalHazard,
            'details' => $details,
        ];
    }

    private function isConnected(array $adj, string $start, string $target): bool
    {
        if (!isset($adj[$start]) || !isset($adj[$target])) {
            return false;
        }
        $visited = [$start => true];
        $queue = [$start];
        while (!empty($queue)) {
            $u = array_shift($queue);
            if ($u === $target) {
                return true;
            }
            foreach (array_keys($adj[$u] ?? []) as $v) {
                if (!isset($visited[$v])) {
                    $visited[$v] = true;
                    $queue[] = $v;
                }
            }
        }
        return false;
    }
}
