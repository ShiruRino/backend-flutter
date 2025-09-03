<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiInstrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return response()->json([
            "status"=> true,
            "data"=> $students
        ]);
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
        $rules = [
            'nama_lengkap' => 'required',
            'id_majore' => 'required',
            'nik' => 'required',
            'kartu_keluarga' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'pendidikan_terakhir' => 'required',
            'nama_sekolah' => 'required',
            'kejuruan' => 'required',
            'nomor_hp' => 'required',
            'email' => 'required',
            'aktivitas_saat_ini' => 'nullable',
            'status' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()){
            return response()->json([
                'status'=> false,
                'errors'=> $validator->errors()
            ],422);
        }
        Student::create($request->all());

        return response()->json([
            'status'=> true,
            'message'=> 'Data has been stored'
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($email)
    {
        //
    }
    public function showEmail($email)
    {
        $student = Student::where('email',$email)->get();
        if(!$student) {
            return response()->json([
                'status' => false,
                'message' => "Data tidak ditemukan",
            ], 404);

        }

        return response()->json([
            'status' => true,
            'data' => $student,
        ]);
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
         $student = Student::findOrFail($id);
        $rules = [
            'nama_lengkap' => 'required',
            'id_majore' => 'required',
            'nik' => 'required',
            'kartu_keluarga' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'pendidikan_terakhir' => 'required',
            'nama_sekolah' => 'required',
            'kejuruan' => 'required',
            'nomor_hp' => 'required',
            'email' => 'required',
            'aktivitas_saat_ini' => 'nullable',
            'status' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Data gagal di Update',
                'errors' => $validator->errors(),
            ],422);
    };

    $student->fill($request-> all());
    $student->save();

    return response()->json([
        'status' => true,
        'message' =>"Data berhasil di Update",
        'data'=> $student
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        return response()->json([
            'status' => true,
            'message' => "Data has been deleted successfully"
        ]);
    }
}
