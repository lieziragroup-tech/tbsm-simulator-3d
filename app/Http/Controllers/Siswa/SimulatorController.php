<?php
namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Scenario;
use App\Models\Subsystem;

class SimulatorController extends Controller
{
    public function index()
    {
        $subsystems = Subsystem::orderBy('sort_order')->get();
        $scenarios = Scenario::with('subsystem')->where('is_active', true)->orderBy('code')->get();
        return view('simulator.workbench3d', compact('subsystems', 'scenarios'));
    }
}
