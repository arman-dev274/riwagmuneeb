<style> .shipping-option {
        border: 1px solid #0d6efd;
        border-radius: 12px;
        padding: 14px 16px;
        cursor: pointer; 
        transition: 0.3s; 
        background-color: #f8f9fa;
     }
    .shipping-option.active { background-color: #e7f1ff; }
    .shipping-option:hover { background-color: #eef5ff; } 
    .shipping-price {font-weight: 500; } 
</style>
<script>
       
    $(document).ready(function() {
    $('#apply_coup').on('click', function() {
        let couponCode = $('#coupon_code').val().trim(); 
        let total = {{($product->discount_price * $quantity)+$amount}};
        if (!couponCode) return;
        
            $.ajax({
            url: "{{ route('apply.coupon') }}",
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                coupon_code: couponCode,
                amount: total,
            },
            success: function(response) {
                if (response.success) {
                    $('#message').val(response.discount).css('color','green');
                    $('#total').text(response.total.toFixed(2));
                    $('#discount').show().text('Discount');
                    $('#discountTotal').show().text('- €' + response.discount.toFixed(2));
                } else {
                    $('#message').text(response.message).css('color', 'red');
                    $('#total').text(total.toFixed(2));
                    $('#discount').hide();
                    $('#discountTotal').hide();
                    
                }
            },
            error: function() {
                $('#message').text('Something went wrong.').css('color', 'red');
            }
        });
    });
});

    </script>
<x-layout>
    <x-slot:title>
        Checkout - Riwag Center
    </x-slot>
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-1"></div>
            <h1 class="fs-4 col ">Riwag Center</h1>
        </div>     

    </div>
    <hr class="mb-0">
    <div class="container-fluid">
    <div class="row px-4">
        <div class="col-md-1">
            
        </div>
        <div class="col-md-6 ">
            <div class="container mt-4">
                   @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li style="font-size:13px">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <h4>Contact</h4>
             
            <form action="/checkout" method="post">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-12 ">
                        <div class="form-floating">
                            <input type="email" name="email" id="" value="{{Auth::check() ? Auth::user()->email : ''}}" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="Email Address">
                            <label for="" class="form-label">Email</label>

                        </div>
                    </div>    
                    <h4 class="mt-4">Delivery</h4>
                   <div class="col-md-12">
                     <div class="form-floating ">
                        <select name="country" id="country" class="form-select rounded-4" placeholder="Enter your country">
                                <option value="Pakistan" Selected >Pakistan </option>
                            </select>
                        <label class="text-secondary" for="country">Select Country *</label>
                    </div>
                   </div>   
                   <div class="col-md-6">
                    <div class="form-floating">
                            <input type="text" name="first_name" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="First Name">
                            <label for="" class="form-label">First Name(Optional)</label>
                        </div>
                    </div>
                   <div class="col-md-6">
                    <div class="form-floating">
                            <input type="text" name="last_name" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="Last Name">
                            <label for="" class="form-label">Last Name</label>
                        </div>
                   </div>  
                   <div class="col-md-12">
                    <div class="form-floating">
                            <input type="text" name="address" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="Place  Address">
                            <label for="" class="form-label">Address</label>
                        </div>
                   </div> 
                   <div class="col-md-12">
                    <div class="form-floating">
                            <input type="text" name="apartment" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="House number">
                            <label for="" class="form-label">Apartment, Suite, etc. (optional)</label>
                        </div>
                   </div>      
                   <div class="col-md-6">
                    <div class="form-floating">
                            <input type="text" name="city" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="City">
                            <label for="" class="form-label">City</label>
                        </div>
                   </div>
                   <div class="col-md-6">
                    <div class="form-floating">
                            <input type="text" name="address" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="card">
                            <label for="" class="form-label">Posted Card</label>
                        </div>
                   </div>
                    @if(!Auth::check())
                    <div class="col-md-12">
                    <div class="form-floating">
                            <input type="password" name="password" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="password">
                            <label for="" class="form-label">Password</label>
                        </div>
                   </div>
                   @endif
                    <div class="col-md-12">
                    <div class="form-floating">
                            <input type="number" name="phone" id="" class="form-control rounded-4 form-control" style="font-size:14px;" placeholder="Enter the Phone number">
                            <label for="" class="form-label">Phone Number</label>
                        </div>
                   </div>
                   <h6 class="mt-4 pt-2 mb-0 pb-0">Shipping Method</h6>
                   <div class="col-md-12">
                    <div class="shipping-option d-flex rounded-3 justify-content-between align-items-center active"> <span class="shipping-title" style="font-size:14px;">Standard</span> <span class="shipping-price" style="font-size:14px;">Rs 299.00</span> </div>
                   </div>
                   <h4 class="mt-4 pt-2 mb-0 pb-0">Payment</h4>
                   <div class="col-md-12">
                    <div class="shipping-option d-flex rounded-3 justify-content-start active"> <span class="shipping-title" style="font-size:14px;">Cash on Delivery(COD)</span> </div>
                   </div>
                   <input type="hidden" name="subtotal" value="{{$variant->discount_price * $quantity}}">
                    <input type="hidden" name="shipping" value="{{$amount}}">
                    <input type="hidden" name="product_id" value="{{$product->id}}">
                    <input type="hidden" name="variant" value="{{$variant->id}}">
                    <input type="hidden" name="quantity" value="{{$quantity}}">
                    <input type="hidden" name="discount" id="discount" value="0">
                    <input type="hidden" name="price" value="{{$variant->discount_price}}">
                    <input type="hidden" name="total" value="{{($variant->discount_price * $quantity)+ $amount,2}}">
                   <div class="d-md-none d-block">
                    
                            <div class="d-flex align-items-start justify-content-between p-3 ">

                                <!-- Left side (image + info) -->
                            <div class="d-flex align-items-center gap-3">

                                <!-- Image with badge -->
                                <div class="position-relative">
                                    <img src="{{asset($product->images->value('img_path'))}}"
                                        class="rounded-3 border"
                                        width="70" height="70" style="object-fit: cover;" />

                                    <!-- Quantity badge -->
                                    <span class="position-absolute top-0 start-100 translate-middle 
                                                badge rounded-pill bg-dark">
                                        {{$quantity}}
                                    </span>
                                </div>

                                <!-- Product info -->
                                <div>
                                    <div class="fw-medium">{{$product->product_name}}</div>
                                    <div class="text-muted small text-capitalize">
                                        {{$variant->color}} / {{$variant->size}}
                                    </div>
                                </div>

                            </div>

                            <!-- Right side (price) -->
                            <div class="text-end">
                                <div class="fw-medium">Rs {{number_format($variant->discount_price * $quantity,2)}}</div>
                            </div>
                            

                            </div>
                            <!-- Discount Code -->
                                <div class="d-flex gap-2 mb-4 container">
                                    <div class="form-floating w-100">
                                    <input type="text" class="form-control rounded-4" id="coupon_code" style="font-size:13px" placeholder="Discount code">
                                    
                                    <label for="">Discount Code</label>
                                    </div>
                                    
                                    <button class="btn btn-light border px-3" id="apply_coup">Apply</button>
                                </div>

                                <!-- Summary -->
                                <div class="mb-2 d-flex justify-content-between container">
                                    <span>Subtotal</span>
                                    <span>Rs {{ number_format($variant->discount_price * $quantity, 2) }}</span>
                                </div>

                                <div class="mb-3 d-flex justify-content-between align-items-center container">
                                    <span>
                                        Shipping 
                                        <span class="text-muted small ms-1">?</span>
                                    </span>
                                    <span>Rs {{number_format($amount)}}</span>
                                </div>

                                <div class="container">
                                <hr>
                                </div>

                                <!-- Total -->
                                <div class="d-flex justify-content-between align-items-center container">
                                    <h5 class="mb-0 fw-bold">Total</h5>
                                    <div class="text-end">
                                        <small class="text-muted me-1">PKR</small>
                                        <span class="fs-4 fw-bold">Rs <span id="total">{{number_format(($variant->discount_price * $quantity)+ $amount,2)}}</span></span>
                                    </div>
                                </div>
                   </div>
                   <div class="col-md-12 mt-5 mb-5 pb-2">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary px-4 py-3" style="font-weight:500;font-size:15px;">Complete Order</button>
                    </div>
                   </div>
                   <hr>
                   <div class="d-flex mt-0">

                   <a href="#" style="font-size:14px" class="me-2">Refund policy</a>
                   <a href="#" style="font-size:14px" class="me-2">Shipping</a>
                   <a href="#" style="font-size:14px" class="me-2">Privacy Policy</a>
                   <a href="#" style="font-size:14px" class="me-2">Terms of service</a>
                   <a href="#" style="font-size:14px" class="me-2">Contact</a>
                   </div>

                </div>                
            </form>
            </div>
        </div>
        <div class="col-md-5 scroll d-md-block d-none  shadow-0 border-start bg-light">

            <div class="d-flex align-items-start justify-content-between p-3 ">

                <!-- Left side (image + info) -->
            <div class="d-flex align-items-center gap-3">

                <!-- Image with badge -->
                <div class="position-relative">
                    <img src="{{asset($product->images->value('img_path'))}}"
                        class="rounded-3 border"
                        width="70" height="70" style="object-fit: cover;" />

                    <!-- Quantity badge -->
                    <span class="position-absolute top-0 start-100 translate-middle 
                                badge rounded-pill bg-dark">
                        {{$quantity}}
                    </span>
                </div>

                <!-- Product info -->
                <div>
                    <div class="fw-medium">{{$product->product_name}}</div>
                    <div class="text-muted small text-capitalize">
                        {{$variant->color}} / {{$variant->size}}
                    </div>
                </div>

            </div>

            <!-- Right side (price) -->
            <div class="text-end">
                <div class="fw-medium">Rs {{number_format($variant->discount_price * $quantity,2)}}</div>
            </div>
            

            </div>

                <!-- Discount Code -->
                <div class="d-flex gap-2 mb-4 container">
                    <div class="form-floating w-100">
                    <input type="text" class="form-control rounded-4" id="coupon_code" style="font-size:13px" placeholder="Discount code">
                    
                    <label for="">Discount Code</label>
                    </div>
                    
                    <button class="btn btn-light border px-3" id="apply_coup">Apply</button>
                </div>

                <!-- Summary -->
                <div class="mb-2 d-flex justify-content-between container">
                    <span>Subtotal</span>
                    <span>Rs {{ number_format($variant->discount_price * $quantity, 2) }}</span>
                </div>

                <div class="mb-3 d-flex justify-content-between align-items-center container">
                    <span>
                        Shipping 
                        <span class="text-muted small ms-1">?</span>
                    </span>
                    <span>Rs {{number_format($amount)}}</span>
                </div>

                <div class="container">
                <hr>
                </div>

                <!-- Total -->
                <div class="d-flex justify-content-between align-items-center container">
                    <h5 class="mb-0 fw-bold">Total</h5>
                    <div class="text-end">
                        <small class="text-muted me-1">PKR</small>
                        <span class="fs-4 fw-bold">Rs <span id="total">{{number_format(($variant->discount_price * $quantity)+ $amount,2)}}</span></span>
                    </div>
                </div>
        </div>
    </div>
    </div>

</x-layout>