<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Component;
use App\Models\HazardRule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->get();
        $components = Component::withCount('terminals')->get();
        $hazards = HazardRule::orderByDesc('severity')->get();
        return view('admin.dashboard', compact('users', 'components', 'hazards'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis_nip' => ['required', 'string', 'max:32', 'unique:users,nis_nip'],
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'in:admin,guru,siswa'],
            'class_name' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'string', 'min:6'],
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);
        return redirect()->route('admin.dashboard')->with('status', 'Pengguna berhasil dibuat.');
    }
}
