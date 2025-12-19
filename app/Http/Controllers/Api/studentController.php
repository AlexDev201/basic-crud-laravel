<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class studentController extends Controller{
    //
    public function index(){
       $students = Student::all();

        if($students->isEmpty()) {
            $data = [
                'status' => 404,
                'message' => 'No students found'
            ];
            return response()->json($data, 404);
        }

        return response()->json($students, 200);

    }

    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:student,email',
            'phone' => 'required|string|max:15',
            'language' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ],400 );
        }

        $student = Student::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'language' => $request->input('language'),
        ]);

        if(!$student){
            return response()->json([
                'status' => 500,
                'message' => 'Failed to create student'
            ], 500);
        }

        return response()->json([
            'status' => 201,
            'message' => 'Student created successfully',
            'student' => $student
        ], 201);

        
    }

    public function show($id){
        $student = Student::find($id);
        
        if (!$student) {
            return response()->json([
                'status' => 404,
                'message' => 'Student not found hdp'
            ], 404);
        }

        $data = [
            'status' => 200,
            'student' => $student
        ];

        return response()->json($data, 200);
    }
    
    public function destroy($id){
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'status' => 404,
                'message' => 'Student not found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'status' => 200,
            'message' => 'Student deleted successfully'
        ], 200);
    }

    public function update(Request $request, $id){
        $student = Student::find($id);

        if (!$student) {
            $data = [
                'status' => 404,
                'message' => 'Student not found'
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:student,email,'.$id,
            'phone' => 'required|string|max:15',
            'language' => 'required|string|max:50',
        ]);

        if ($validator->fails()) {
            $data= [
                'status' => 400,
                'errors' => $validator->errors()
            ];
            return response()->json($data, 400);
        }

        $student->update($request->all());

        $data = [
            'status' => 200,
            'message' => 'Student updated successfully',
            'student' => $student
        ];

        return response()->json($data, 200);
    }

    public function updatePartial(Request $request, $id){
        $student = Student::find($id);

        if (!$student) {
            $data = [
                'status' => 404,
                'message' => 'Student not found'
            ];
            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:student,email,'.$id,
            'phone' => 'sometimes|required|string|max:15',
            'language' => 'sometimes|required|string|max:50',
        ]);

        if ($validator->fails()) {
            $data= [
                'status' => 400,
                'errors' => $validator->errors()
            ];
            return response()->json($data, 400);
        }

        $student->update($request->all());

        $data = [
            'status' => 200,
            'message' => 'Student partially updated successfully',
            'student' => $student
        ];

        return response()->json($data, 200);
    }

}