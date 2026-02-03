<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Validator;
use App\Models\OurServices;


class OurservicesController extends Controller
{




    public function our_services()
    {
        $our_services = OurServices::all();
        return view('admin.pages.our-services.index', compact('our_services'));
    }
  public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
    ]);

    $data = $request->only([
        'title', 'des1', 'des2', 'des3', 'fc1', 'fc2', 'img'
    ]);

    // fc1 upload
    if ($request->hasFile('fc1')) {
        $file = $request->file('fc1');
        $name = time() . '_fc1.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/ourservice'), $name);
        $data['fc1'] = $name;
    }

    // fc2 upload
    if ($request->hasFile('fc2')) {
        $file = $request->file('fc2');
        $name = time() . '_fc2.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/ourservice'), $name);
        $data['fc2'] = $name;
    }

    // image upload
    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $name = time() . '_img.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/ourservice'), $name);
        $data['img'] = $name;
    }

    if ($request->id) {
        $services = OurServices::findOrFail($request->id);
        $services->update($data);

        return response()->json([
            'message' => 'Services Updated Successfully',
            'redirect' => route('our-services')
        ]);
    } else {
        OurServices::create($data);

        return response()->json([
            'message' => 'Services Created Successfully',
            'redirect' => route('our-services')
        ]);
    }
}





    public function edit($id)
    {
        $services = OurServices::findOrFail($id);

        return view('admin.pages.our-services.edit', compact('services'));
    }

    // UPDATE DATA (AJAX)
   public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'title' => 'nullable|string|max:255',

        
       
    ]);

    if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors()
        ], 422);
    }

    $our_services = OurServices::findOrFail($id);

    $data = $request->only(['title', 'des1', 'des2', 'des3']);

    if ($request->hasFile('fc1')) {
        $file = $request->file('fc1');
        $name = time().'_fc1.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/ourservice'), $name);
        $data['fc1'] = $name;
    }

    if ($request->hasFile('fc2')) {
        $file = $request->file('fc2');
        $name = time().'_fc2.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/ourservice'), $name);
        $data['fc2'] = $name;
    }

    if ($request->hasFile('img')) {
        $file = $request->file('img');
        $name = time().'_img.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/ourservice'), $name);
        $data['img'] = $name;
    }

    $our_services->update($data);

    return response()->json([
        'status' => true,
        'message' => 'Services updated successfully'
    ]);
}
}