<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        return Student::all();
    }

    public function store(Request $request)
    {
        $rules = [
            'grade' => 'required|in:X,XI,XII',
            'photo_profile' => 'nullable|image|mimes:jpg,png,jpeg',
            'name' => 'required',
            'nis' => 'required|unique:students,nis',
            'rombel' => 'required',
            'password' => 'required',

            'portofolio' => 'nullable|file',
            'sertifikat' => 'nullable|file',
            'cv' => 'nullable|file',
            'kartu_pelajar' => 'nullable|file',
            'ig' => 'nullable|string',
            'linkedin' => 'nullable|string',
        ];

        $validate = Validator::make($request->all(), $rules);

        if ($validate->fails()) {
            return response()->json($validate->errors(), 422);
        }

        // simpan file
        $data = $request->all();

        if ($request->hasFile('photo_profile')) {
            $data['photo_profile'] = $request->file('photo_profile')->store('photo_profile', 'public');
        }

        foreach (['portofolio','sertifikat','cv','kartu_pelajar'] as $fileField) {
            if ($request->hasFile($fileField)) {
                $data[$fileField] = $request->file($fileField)->store($fileField, 'public');
            }
        }

        // hash password
        $data['password'] = bcrypt($data['password']);

        $student = Student::create($data);

        return response()->json($student, 201);
    }
}


