<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TenantController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'domain'   => 'required|string|unique:tenants,domain|max:255',
            'settings' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $tenant = Tenant::create([
            'name'     => $request->name,
            'domain'   => $request->domain,
            'settings' => $request->settings ?? [],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tenant created successfully',
            'data'    => $tenant
        ], 201);
    }

    public function index()
    {
        // Mengambil semua tenant (biasanya untuk Super Admin)
        return response()->json(Tenant::all());
    }
}
