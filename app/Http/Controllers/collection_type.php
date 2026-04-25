<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\titles;
use App\Models\product;
use App\Models\ProductVariant;
use App\Models\product_image;
class collection_type extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category=titles::all();
        $product=product::all();
        return view('collection',compact('category','product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category=titles::all();
        return view('productAdd',compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name'    => 'required|string|max:255',
            'vendor'          => 'required|string|max:255',
            'text'            => 'nullable|string',
            'category'        => 'required|string|max:255',
            'price'           => 'required|numeric|min:0',
            'discount_price'  => 'nullable|numeric|min:0|lte:price',
            'quantity'        => 'required|array',
            'quantity.*'        => 'required|integer|min:1',

            'color'           => 'nullable|array',
            'color.*'         => 'nullable|string|max:100',
            'size'            => 'required|array',
            'size.*'          => 'required|string|max:50',

            'images'           => 'required|array',
            'images.*'           => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
       
        $store=new product;
        $store->product_name=$request->product_name;
        $store->vendor=$request->vendor;
        $store->text=$request->text;
        $store->category_id=$request->category;
        $store->price=$request->price;
        $store->discount_price=$request->discount_price;
        $store->save();

        foreach ($request->size as $key => $size) {
            $productVent=new ProductVariant();
            $productVent->product_id=$store->id;
            $productVent->size=$size;
            $productVent->color=$request->color[$key];
            $productVent->stock=$request->quantity[$key];
            $productVent->save();
        }
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
            $path=$image->store('images','public');

            $productImg=new product_image();
            $productImg->product_id=$store->id;
            $productImg->img_path=$path;
            $productImg->save();
            }
        }

        return back()->with('success','Product Added.');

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
             'product_name'    => 'required|string|max:255',
            'vendor'          => 'required|string|max:255',
            'text'            => 'nullable|string',
            'category'        => 'required|string|max:255',
            'price'           => 'required|numeric|min:0',
            'discount_price'  => 'nullable|numeric|min:0|lte:price',
            'quantity'        => 'required|array',
            'quantity.*'        => 'required|integer|min:1',

            'color'           => 'nullable|array',
            'color.*'         => 'nullable|string|max:100',
            'size'            => 'required|array',
            'size.*'          => 'required|string|max:50',

            'images'           => 'nullable|array',
            'images.*'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
      
        
        $store=product::find($id);
        $store->product_name=$request->product_name;
        $store->vendor=$request->vendor;
        $store->text=$request->text;
        $store->category_id=$request->category;
        $store->price=$request->price;
        $store->discount_price=$request->discount_price;
        $store->save();
        
        foreach ($request->size as $key => $size) {
            $variantId= $request->variant_id[$key] ;
            if ($variantId) {
            $productVent=ProductVariant::find($variantId);

            }else{
            $productVent=new ProductVariant();
            $productVent->product_id=$store->id;
            }
            $productVent->size=$size;
            $productVent->color=$request->color[$key];
            $productVent->stock=$request->quantity[$key];
            $productVent->save();
            $keepIds[]=$productVent->id;
        }
            ProductVariant::where('product_id', $store->id)
            ->whereNotIn('id', $keepIds)
            ->delete();
            
            if ($request->delete_images) {
                # code...
                foreach ($request->delete_images as $imgId) {
                    $image=product_image::find($imgId);
                    if ($image) {
                        $image->delete();
                    }
                }
            }
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
            $path=$image->store('images','public');

            $productImg=new product_image();
            $productImg->product_id=$store->id;
            $productImg->img_path=$path;
            $productImg->save();
            }
        }

        return back()->with('success','Data Update Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function ProductDelete(string $id){
        Product::destroy($id);
        $variant=ProductVariant::where('product_id',$id)->get();
        foreach ($variant as $value) {
            $value->delete();
        }
        $images=product_image::where('product_id',$id)->get();
        foreach ($images as $img) {
            $img->delete();
        }
        return back()->with('error','Product Delete.');
    }
    public function destroy(string $id)
    {
        collectionType::destroy($id);

        return back()->with('error','Collection Type Delete.');
    }
}
