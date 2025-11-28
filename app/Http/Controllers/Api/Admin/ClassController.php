<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Traits\ApiResponseTrait;
use App\Traits\ApiValidationTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClassController extends Controller
{
    use ApiResponseTrait, ApiValidationTrait;
    
    public function index()
    {
        return $this->successResponse(SchoolClass::with('sections', 'subjects')->paginate(10));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:50', 'unique:school_classes,code'],
            'description' => ['nullable', 'string'],
        ]);

        $class = SchoolClass::create($data);

        return response()->json($class, Response::HTTP_CREATED);
    }

    public function show(SchoolClass $class)
    {
        return $class->load('sections', 'subjects');
    }

    public function update(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'name'        => ['sometimes', 'string', 'max:255'],
            'code'        => ['sometimes', 'string', 'max:50', 'unique:school_classes,code,' . $class->id],
            'description' => ['nullable', 'string'],
        ]);

        $class->update($data);

        return response()->json($class);
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
