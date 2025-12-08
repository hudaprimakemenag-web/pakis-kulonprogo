<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

class GenerateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $arrayInstitutions = [];
        //perulangan 8x fetch data dari api emis kemenag
        for ($i = 1; $i <= 16; $i++) {
            $data = Http::withToken($this->getToken())
                ->get("https://api-emis.kemenag.go.id/v1/institutions/pontren/list?page=" . $i . "&institution_type_id=7");
            $result = json_decode($data->body());
            // dd($result);
            foreach ($result->results as $item) {
                Institution::updateOrCreate(
                    ['id_emis' => $item->id],
                    [
                        'tipe_id' => 'b6ceda53-33c2-48af-8d37-82939e531f06',
                        'nsm' => $item->nsm,
                        'name' => $item->name,
                        'logo' => $item->logo,
                        'address' => $item->location->address,
                        'province_id' => $item->location->province_id,
                        'province_name' => $item->location->province->province,
                        'city_id' => $item->location->city_id,
                        'city_name' => $item->location->city->city,
                        'district_id' => $item->location->district_id,
                        'postal_code' => $item->location->postal_code,
                    ]
                );
                // $datanya = [
                //     'id_emis' => $item->id,
                //     'tipe_id' => $item->institution_type_id,
                //     'nsm' => $item->nsm,
                //     'name' => $item->name,
                //     'logo' => $item->name,
                //     'address' => $item->location->address,
                //     'province_id' => $item->location->province_id,
                //     'province_name' => $item->location->province->province,
                //     'city_id' => $item->location->city_id,
                //     'city_name' => $item->location->city->city,
                //     'district_id' => $item->location->district_id,
                //     'postal_code' => $item->location->postal_code,
                // ];
                // dd($datanya);
            }

            //simpan data ke database institutions
            // foreach ($result->data as $item) {
            // Institution::updateOrCreate(
            //     ['id_emis' => $item->id],
            //     [
            //         'tipe_id' => $item->institution_type_id,
            //         'nsm' => $item->nsm,
            //         'name' => $item->name,
            //         'logo' => $item->name,
            //         'address' => $item->location->address,
            //         'province_id' => $item->location->province_id,
            //         'province_name' => $item->location->province->province,
            //         'city_id' => $item->location->city_id,
            //         'city_name' => $item->location->city->city,
            //         'district_id' => $item->location->district_id,
            //         'postal_code' => $item->location->postal_code,
            //     ]
            // );
            // }
        }
        // $data = Http::withToken($this->getToken())
        //     ->get('https://api-emis.kemenag.go.id/v1/institutions/pontren/list?page=1&institution_type_id=1');
        // $result = json_decode($data->body());

        // dd($result);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function getToken()
    {
        $token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL2FwaS1lbWlzLmtlbWVuYWcuZ28uaWQvdjEvYWNjb3VudHMvbG9naW4iLCJpYXQiOjE3NjQzMDIwOTUsImV4cCI6MTc2NDMxODI5NSwibmJmIjoxNzY0MzAyMDk1LCJqdGkiOiJNU2RxejFRaWVwZ28yQmlJIiwic3ViIjozMTU3OTYsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjciLCJyb2xlX2lkIjoyNywicm9sZV9sZXZlbF9pZCI6NCwicm9sZV9zY29wZV9pZCI6MiwiaWRlbnRpZmlhYmxlX2ZpZWxkIjoiY2l0eV9pZCIsImlkZW50aWZpYWJsZV9pZCI6MzQwMSwicmVhbF9pcCI6IjEyNy4wLjAuMSJ9.xJZHu5xYi4HPBDpCQERNOvXoIRlFSgxQ6CNG7emkCAY";
        return $token;
    }
}
