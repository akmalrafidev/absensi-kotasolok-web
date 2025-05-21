<?php

namespace App\Http\Controllers\OrgUnit;

use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\OrgUnit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrgUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $title = "Jabatan";
        $orgUnits = OrgUnit::with(['parent', 'users', 'children', 'offices'])
            ->orderBy('is_head_role', 'desc')
            ->orderBy('role_level')
            ->get();

        // dd($orgUnits);

        $headOfDepartment = OrgUnit::where('org_unit_name', 'Kepala Dinas')->first();

        return view('org_unit.index', compact('orgUnits', 'headOfDepartment', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $title = "Tambah Data Jabatan";
        $orgUnits = OrgUnit::all();
        $offices = Office::all();

        return view('org_unit.create', [
            'title' => $title,
            'orgUnits' => $orgUnits,
            'offices' => $offices,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'org_unit_name' => 'required|string|max:255',
                'office_id' => 'required|exists:offices,office_id',
                'parent_id' => 'nullable|exists:org_units,org_unit_id',
                // 'role_level' => 'required|integer',
                // 'is_head_role' => 'nullable|boolean',
            ]);

            // $isHead = $request->has('is_head_role') && $request->is_head_role;

            // if ($isHead) {
            //     $exists = OrgUnit::where('office_id', $request->office_id)
            //         ->where('role_level', $request->role_level)
            //         ->where('is_head_role', true)
            //         ->exists();

            //     if ($exists) {
            //         return back()->withErrors('Jabatan yang dipilih hanya bisa satu saja!')->withInput();
            //     }
            // }

            $getParentId = OrgUnit::where('org_unit_id', $request->parent_id)->first();
            // dd($getParentId)

            if ($getParentId != null && $request->is_head_role == true) {
                OrgUnit::create([
                    'org_unit_name' => $request->org_unit_name,
                    'office_id' => $request->office_id,
                    'parent_id' => $request->parent_id,
                    'role_level' => $getParentId->role_level + 1,
                    'is_head_role' => true,
                ]);
            } else {
                OrgUnit::create([
                    'org_unit_name' => $request->org_unit_name,
                    'office_id' => $request->office_id,
                    'parent_id' => $request->parent_id,
                    'role_level' => 7,
                    'is_head_role' => false,
                ]);
            }


            return redirect()->route('orgUnit.index')->with('success', 'Jabatan berhasil ditambah!');
        } catch (\Exception $e) {
            Log::error('Failed to create org unit: ' . $e->getMessage());
            return back()->withErrors('Terjadi kesalahan ketika input data jabatan. Silahkan coba lagi! ' . $e->getMessage());
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $orgUnitId
     * @return \Illuminate\Http\Response
     */
    public function show($orgUnitId)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $orgUnitId
     * @return \Illuminate\Http\Response
     */
    public function edit($orgUnitId)
    {
        $title = "Ubah Data Jabatan";

        $orgUnit = OrgUnit::findOrFail($orgUnitId);
        // $findChildrenId = OrgUnit::where('parent_id', $orgUnit->org_unit_id)->get();

        // Only fetch possible parent org units that are head roles, and not Admins (role_level != 1)
        $orgUnits = OrgUnit::where('org_unit_id', '!=', $orgUnitId)
            ->where('is_head_role', true)
            ->where('role_level', '!=', 1)
            ->get();

        // Get users in the current org unit and its children
        $childOrgUnitIds = OrgUnit::where('parent_id', $orgUnit->org_unit_id)->pluck('org_unit_id')->toArray();
        $relatedUsers = User::whereIn('org_unit_id', array_merge([$orgUnit->org_unit_id], $childOrgUnitIds))->get();
        // dd($relatedUsers);

        return view('org_unit.edit', compact('orgUnit', 'orgUnits', 'relatedUsers', 'title'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $orgUnitId
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $orgUnitId)
    {
        try {
            $request->validate([
                'org_unit_name' => 'required|string|max:255',
                'parent_id' => 'nullable|exists:org_units,org_unit_id',
                'is_head_role' => 'nullable|boolean',
                'user_updates' => 'nullable|array',
                'user_updates.*' => 'nullable|integer|exists:org_units,org_unit_id', // updated to validate org_unit_id per user
            ]);

            $orgUnit = OrgUnit::where('org_unit_id', $orgUnitId)->firstOrFail();
            $getParentId = OrgUnit::where('org_unit_id', $request->parent_id)->first();

            $newRoleLevel = $getParentId ? $getParentId->role_level + 1 : 7;
            $isHeadRole = $request->is_head_role == true && $newRoleLevel <= 6;

            if ($isHeadRole) {
                OrgUnit::where('office_id', $orgUnit->office_id) // use existing orgUnit's office_id
                    ->where('is_head_role', true)
                    ->where('org_unit_id', '!=', $orgUnitId)
                    ->update(['is_head_role' => false]);
            }

            $orgUnit->update([
                'org_unit_name' => $request->org_unit_name,
                'parent_id' => $request->parent_id,
                'role_level' => $newRoleLevel,
                'is_head_role' => $isHeadRole,
            ]);

            // 🔁 Update each selected user with their new org_unit_id
            if ($request->has('user_updates')) {
                foreach ($request->input('user_updates') as $userId => $newOrgUnitId) {
                    if ($newOrgUnitId) {
                        $user = User::find($userId);

                        if ($user && $user->org_unit_id != $newOrgUnitId) {
                            $user->org_unit_id = $newOrgUnitId;
                            $user->save();
                        }
                    }
                }
            }

            return redirect()->route('orgUnit.index')->with('success', 'Jabatan ' . $orgUnit->org_unit_name . ' berhasil diperbaharui!');
        } catch (\Exception $e) {
            Log::error('Failed to update org unit: ' . $e->getMessage());
            return back()->withErrors('Terjadi kesalahan ketika mengubah data jabatan. Kesalahan: ' . $e->getMessage());
        }
    }




    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $orgUnitId
     * @return \Illuminate\Http\Response
     */
    public function destroy($orgUnitId)
    {
        try {
            $orgUnit = OrgUnit::findOrFail($orgUnitId);

            // Soft delete strategy: replace role_level to hide it from active view
            $orgUnit->update(['role_level' => 9999]);

            return redirect()->route('org-units.index')->with('success', 'Organizational unit deactivated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to deactivate org unit: ' . $e->getMessage());
            return back()->withErrors('Failed to deactivate organizational unit. Please try again later.');
        }
    }
}
