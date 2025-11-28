<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SectionController extends Controller
{
    public function index()
    {
        return Section::with('schoolClass')->paginate(20);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
        ]);

        $section = Section::create($data);

        return response()->json($section, Response::HTTP_CREATED);
    }

    public function show(Section $section)
    {
        return $section->load('schoolClass');
    }

    public function update(Request $request, Section $section)
    {
        $data = $request->validate([
            'name'            => ['sometimes', 'string', 'max:255'],
            'school_class_id' => ['sometimes', 'exists:school_classes,id'],
        ]);

        $section->update($data);

        return response()->json($section);
    }

    public function destroy(Section $section)
    {
        $section->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
