<?php

namespace App\Http\Controllers;

use App\Models\Port;
use App\Models\Country;
use Illuminate\Http\Request;

class PortController extends Controller
{
    public function index()
    {
        $countries = Country::orderBy('name')->get();
        return view('ports.index', compact('countries'));
    }

    public function apiPorts(Request $request)
    {
        $query = Port::query();

        if ($request->filled('search')) {
            $query->where('port_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('country')) {
            $query->where('country_code', strtoupper($request->country));
        }

        $ports = $query->get();
        return response()->json($ports);
    }

    public function search(Request $request)
    {
        $ports = Port::where('port_name', 'like', '%' . $request->q . '%')
            ->orWhere('country_name', 'like', '%' . $request->q . '%')
            ->limit(20)
            ->get();
        return response()->json($ports);
    }
}
