<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Country;
use App\Models\Port;
use App\Models\RiskScore;
use App\Models\Article;
use App\Models\RiskAlert;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users'    => User::count(),
            'ports'    => Port::count(),
            'articles' => Article::count(),
            'alerts'   => RiskAlert::where('is_read', false)->count(),
            'risks'    => RiskScore::distinct('country_code')->count(),
        ];

        $recentUsers  = User::latest()->limit(5)->get();
        $recentAlerts = RiskAlert::latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentAlerts'));
    }

    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,user']);
        $user->update(['role' => $request->role]);
        return back()->with('success', 'User role updated.');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete yourself.');
        }
        $user->delete();
        return back()->with('success', 'User deleted.');
    }

    public function ports()
    {
        $ports = Port::orderBy('country_name')->paginate(20);
        return view('admin.ports', compact('ports'));
    }

    public function storePort(Request $request)
    {
        $data = $request->validate([
            'port_name'    => 'required|string',
            'country_code' => 'required|string|max:5',
            'country_name' => 'required|string',
            'lat'          => 'required|numeric',
            'lng'          => 'required|numeric',
            'port_type'    => 'nullable|string',
            'harbor_size'  => 'nullable|string',
        ]);
        Port::create($data);
        return back()->with('success', 'Port added.');
    }

    public function deletePort(Port $port)
    {
        $port->delete();
        return back()->with('success', 'Port deleted.');
    }

    public function markAlertRead(Request $request)
    {
        RiskAlert::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
