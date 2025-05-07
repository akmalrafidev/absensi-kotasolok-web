<?php

namespace App\Http\Controllers\Office;

use App\Http\Controllers\Controller;
use App\Models\Office;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\Validation\Validator as ValidationValidator;

class OfficeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $offices = Office::all();
        $title = "Kantor";

        $officeLocations = $offices->map(function ($office) {
            // Clean unicode minus sign if present
            $cleanLat = str_replace('−', '-', $office->office_lat); // Unicode to ASCII minus
            $cleanLng = str_replace('−', '-', $office->office_long);

            return [
                'id' => 'officeLocation-' . $office->office_id,
                'lat' => floatval($cleanLat),
                'lng' => floatval($cleanLng),
            ];
        })->values()->all();

        // dd($officeLocations);

        return view('office.index', compact(['offices', 'title', 'officeLocations']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('office.create');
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
                'office_name' => 'required|string|max:255',
                'office_address' => 'required|string|max:255',
                'office_lat' => 'required|string|max:255',
                'office_long' => 'required|string|max:255',
                'office_geofence_radius' => 'required|string|max:3'
            ]);

            Office::create($request->all());

            return redirect()->route('office.index')->with('success', 'Kantor berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->route('office.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $officeId
     * @return \Illuminate\Http\Response
     */
    public function show($officeId)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $officeId
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $officeId)
    {
        $office = Office::findOrFail($officeId);
        $title = "Ubah Data Kantor";
        return view('office.edit', compact(['office', 'title']));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $officeId
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $officeId)
    {
        try {
            $office = Office::findOrFail($officeId);

            $validator = FacadesValidator::make($request->all(), [
                'office_name' => 'required|string|max:255',
                'office_address' => 'required|string',
                'office_lat' => 'required|string',
                'office_long' => 'required|string',
                'office_geofence_radius' => 'required|numeric|max:30',
            ], [
                'office_name.required' => 'Nama kantor wajib diisi.',
                'office_address.required' => 'Alamat kantor wajib diisi.',
                'office_lat.required' => 'Latitude wajib diisi.',
                'office_long.required' => 'Longitude wajib diisi.',
                'office_geofence_radius.required' => 'Radius geolokasi wajib diisi dan tidak bisa lebih dari 30 meter.',
                'office_geofence_radius.max' => 'Radius geolokasi tidak bisa lebih dari 30 meter.',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $office->update([
                'office_name' => $request->office_name,
                'office_address' => $request->office_address,
                'office_lat' => $request->office_lat,
                'office_long' => $request->office_long,
                'office_geofence_radius' => $request->office_geofence_radius,
            ]);

            return redirect()->route('office.index')->with('success', 'Data kantor berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $officeId
     * @return \Illuminate\Http\Response
     */
    public function destroy($officeId)
    {
        //
    }
}
