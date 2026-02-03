<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Validator;
use App\Models\Investors;


class InvestorsController extends Controller
{

    public function investors()
    {
        // dd('ok');

        $investors = Investors::all();
        return view('admin.pages.investors.index', compact('investors'));
    }


    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'title' => 'required|string|max:255',
            'tag'   => 'required|string|max:255',
            'des'   => 'required|string',
        ]);

        Investors::create([
            'title' => $request->title,
            'tag'   => $request->tag,
            'des'   => $request->des,
        ]);

        return response()->json([
            'status'   => true,
            'message'  => 'Invester added successfully',
            'redirect' => route('investors')
        ]);
    }





   public function edit($id)
{
    $investor = Investors::findOrFail($id);
    return view('admin.pages.investors.edit', compact('investor'));
}


    //     // UPDATE DATA (AJAX)
   public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'tag'   => 'required|string|max:255',
        'des'   => 'required|string',
    ]);

    $investor = Investors::findOrFail($id);

    $investor->update([
        'title' => $request->title,
        'tag'   => $request->tag,
        'des'   => $request->des,
    ]);

    return response()->json([
        'status'   => true,
        'message'  => 'Investor updated successfully',
        'redirect' => route('investors')
    ]);
}
}
