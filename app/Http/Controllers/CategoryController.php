<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\titles;
use App\Models\product;
use App\Models\contant;
use App\Models\category;
use App\Models\navbar;
use App\Models\Order;
use App\Models\logo;
use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\ProductVariant;
use App\Models\admin\images;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title=titles::all();
        $product=product::all();
        $product=category::all();
        return view('categoryType',compact('title','product'));
    }


    public function collection($type){
       
        $id=category::where('name',str_replace('-',' ',$type))->first();
        $product=product::get();

        $title=titles::all();
        $image=images::all();
        $navbar=navbar::all();
        $logo=logo::find(1);
        $contant=contant::find(1);

        return view('collect',compact('title','logo','navbar','contant','type','id','image','product'));
    }



    public function AddCategoryStore(Request $request){

        $request->validate([
            'name' => 'required|string',
            'product_id' => 'required|array',
            'product_id.*' => 'exists:products,id',
        ]);

        $store=new category();
        $store->name=$request->name;
        $store->product_id=$request->product_id;
        $store->save();
        return redirect()->back()->with('success', 'Saved successfully!');
    }

    public function collections(string $type){
        if ($type === 'all') {
        $product=product::all();
        }else{
        $id=titles::where('text',str_replace('-',' ',$type))->value('id');
        $product=product::where('category_id',$id)->get();
        }
        $title=titles::all();
        $navbar=navbar::all();
        $logo=logo::find(1);
        $contant=contant::find(1);

        $image=images::all();

        return view('collections',compact('title','logo','navbar','contant','type','image','product'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function product( string $type)
    {
        if ($type == null) {
            return redirect()->route('collections.category');
        }
        $title=titles::all();
        $contant=contant::find(1);
        $logo=logo::find(1);
        $id=str_replace('-',' ',$type);
        $products=product::where('product_name',$id)->first();
        return view('products',compact('products','logo','title','contant'));
    }

    /**
     * Checkout form details
     */

    public function checkoutFormStore(Request $request){
        $request->validate([
            'email' => 'required|email',
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'phone' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'subtotal' => 'required',
            'shipping' => 'required',
            'total' => 'required',
        ]);
        if (!Auth::check()) {
        $user=User::where('email',$request->email)->first();
        if ($user && Hash::check($request->password,$user->password)) {
            Auth::login($user);
        }else {
            $user=new User();
            $user->name=$request->first_name . $request->last_name;
            $user->email=$request->email;
            $user->password=$request->password;
            $user->save();
            Auth::login($user);
        }
        }
           $product = Product::findOrFail($request->product_id);
           if ($request->variant) {
           $variant = ProductVariant::findOrFail($request->variant);
           $variant->stock=$request->stock - $request->quantity;
           }else {
           $variant = ProductVariant::where('product_id',$request->product_id)->first();
           $variant->stock=$request->stock - $request->quantity;
           }
           $variant->save();

        // 3. Create order
            $order = new Order();

            $order->email = $request->email;
            $order->first_name = $request->first_name;
            $order->last_name = $request->last_name;
            $order->address = $request->address;
            $order->city = $request->city;
            $order->phone = $request->phone;
            $order->subtotal = $request->subtotal;
            $order->shipping = $request->shipping;
            $order->discount = $request->discount ?? 0;
            $order->total = $request->total;
            $order->payment_method = 'COD';
            $order->status = 'pending';

            $order->save();

        // 4. Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'price' => $request->price,
                'quantity' => $request->quantity,
                'color' => $variant->color ?? null,
                'size' => $variant->size ?? null,
            ]);
        return redirect('/')->with('success', 'Order placed successfully!');
    }

    public function applyCoupon(Request $request){
         $request->validate([
            'coupon_code' => 'required|string',
            'amount' => 'required|numeric'
        ]);
        $code = strtoupper($request->coupon_code);
        $total = $request->amount;

        $discount = 0;

        if ($code === 'SAVE20') {
            // 20% discount
            $discount = ($total * 20) / 100;

        } elseif ($code === 'FLAT20') {
            // Rs 20 discount
            $discount = 20;

        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid coupon code'
            ]);
        }

        if ($discount > $total) {
            $discount = $total;
        }

        $newTotal = $total - $discount;

        return response()->json([
            'success' => true,
            'discount' => round($discount, 2),
            'total' => round($newTotal, 2)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'image'=>'required|image|max:2048',

        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('images', 'public');
        }
        
        
        $store=new titles();
        $store->text=$request->name;
         if ($request->image) {
            $store->image=$image ;

        }
        $store->save();

        return back()->with('success','New Category Added Successfully.');
    }
    
    public function checkoutcode(string $slot,string $variant,string $quantity){
        $product_id=str_replace('-',' ',$slot);
        $product=product::where('product_name',$product_id)->first();
        $variant_id = Hashids::decode($variant)[0];
        $quantity   = Hashids::decode($quantity)[0];
        $variant=productVariant::find($variant_id);
        $charge=contant::find(1);
        preg_match('/\d+/', $charge->text, $matches);
        $amount = $matches[0] ?? 0;
        return view('checkout',compact('product','variant','amount','quantity'));
    }

    public function checkout(Request $request){ 
            $product=product::find($request->product_id);
            $slug=Str::Slug($product->product_name);
            if ($request->tour < 1) {
                return back()->with('error','Sorry.Out of Stock.');
            }
            if ($request->variant_id === null) {
                $id=ProductVariant::where('product_id',$product->id)->value('id');
                $variant  = Hashids::encode($id);     
            }else {
            $variant  = Hashids::encode($request->variant_id);     
            }
            info($variant);

            $quantity = Hashids::encode($request->tour); 
        
        return redirect(url('checkout/' . $slug . '/' . $variant . '/' . $quantity));   
        
    }

    /**
     * Display the specified resource.
     */
    public function headings()
    {
        $tax = contant::all();
        return view('contant',compact('tax'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function contantUpdate(Request $request,string $id)
    {
        $request->validate([
            'location'=>'required|string',
            'text'=>'required|string',
        ]);
        $store=contant::find($id);
        $store->location=$request->location;
        $store->text=$request->text;
        $store->save();

        return back()->with('success','Update Content.');
    }
    public function getStock(Request $request)
    {
        if ($request->color) {
        $variant = ProductVariant::where('product_id', $request->product_id)
            ->where('color', $request->color)
            ->where('size', $request->size)
            ->first();
        }else {
            $variant = ProductVariant::where('product_id', $request->product_id)
            ->where('size', $request->size)
            ->first();
        }

        return response()->json([
            'stock' => $variant ? $variant->stock : null,
            'id'=>$variant ? $variant->id  : null,
            'color'=>$variant ? $variant->color  : null,
            'price'=>$variant ? number_format($variant->discount_price,2)  : null,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'image'=>'nullable|image|max:2048',

        ]);

        $image = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('images', 'public');
        }
        
        $store=titles::find($id);
        $store->text=$request->name;
        $store->image=$image ;
        $store->save();

        return back()->with('success','Update Data successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       titles::destroy($id);
       return back()->with('error','Category Delete.');
    }
}
