<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Validator;
use App\Models\AboutUs;

class PageController extends Controller
{




    public function about_us()
    {
        $about = AboutUs::all();
        return view('admin.pages.about_us.index', compact('about'));
    }
    public function store(Request $request)
    {


        $request->validate([
            'title' => 'required|string|max:255',

        ]);

        $data = $request->only(['title', 'tag1', 'tag2', 'tag3', 'tag4', 'description', 'description2']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/about_us'), $filename);
            $data['image'] = $filename;
        }

        if ($request->id) {
            $aboutUs = AboutUs::findOrFail($request->id);
            $aboutUs->update($data);
            return response()->json([
                'message' => 'About Us Updated Successfully',
                'redirect' => route('about-us')
            ]);
        } else {

        
            AboutUs::create($data);
            return response()->json([
                'message' => 'About Us Created Successfully',
                'redirect' => route('about-us')
            ]);
        }
    }





    public function edit($id)
    {
        $aboutUs = AboutUs::findOrFail($id);

        return view('admin.pages.about_us.edit', compact('aboutUs'));
    }

    // UPDATE DATA (AJAX)
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title'        => 'required|string|max:255',
            'tag1'         => 'nullable|string|max:255',
            'tag2'         => 'nullable|string|max:255',
            'tag3'         => 'nullable|string|max:255',
            'tag4'         => 'nullable|string|max:255',
            'tag5'         => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'description2' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $about = AboutUs::findOrFail($id);

        $about->update($request->except('_token'));

        return response()->json([
            'status' => true,
            'message' => 'About Us updated successfully'
        ]);
    }
}
