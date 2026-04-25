<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin\images;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }
    
    public function adminImages()
    {
        $images=images::all();
        return view('admin.images',compact('images'));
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
        $request->validate([
            'name'=>'required|string|max:255',
            'image'=>'required|image|max:2048',
            'mob_img'=>'required|image|max:2048',

        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('images', 'public');
        }
        if ($request->hasFile('mob_img')) {
            $mobial = $request->file('mob_img')->store('images', 'public');
        }
        
        
        $store=new images();
        $store->description=$request->name;
        $store->image_path=$image;
        $store->mob_img=$mobial;
        $store->save();

        return back()->with('success','Image Upload Succesfull.');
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
         $request->validate([
            'name'=>'required|string|max:255',
            'image'=>'required|image|max:2048',
            'mob_img'=>'required|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('images', 'public');
        }
          if ($request->hasFile('mob_img')) {
            $mobial = $request->file('mob_img')->store('images', 'public');
        }
        
        $store=images::find($id);
        $store->description=$request->name;
        $store->image_path=$image;
        $store->mob_img=$mobial;
        $store->save();
        return back()->with('success','Image Update successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        images::destroy($id);
        return back()->with('error','Image Delete.');
    }
}
