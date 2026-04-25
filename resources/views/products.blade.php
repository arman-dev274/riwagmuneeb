<style>
    .font{
        transition: transform 0.2s ease;
    }
    .font:hover{
    transform: scale(1.2);
    }
    button i {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    }

    button i:hover {
    font-size: 38px;
    }
     .text-center .bg-black:hover{
    transform:translateY(-8px) scale(1);
    }
    .form-input{
    box-shadow: unset!important;
    outline: none!important;
    }
    .btn-dark:hover{
        color:black;
        background-color:white;
    } 
    body {
    overflow-x: hidden;
    }
    a .img2{
        object-fit:cover;
        background-position:center;
        background-size:cover;
    }    
    .object-position{
        object-fit:cover;
        display:flex;
        object-position:center center;
    }
    .btn-group button:hover{
         text-decoration: underline;
        color:white;
        
    }
    .cust-placeholder::placeholder{
        color: #f8f9fa !important;
        opacity: 1;
    }
    .hover-dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    }

    .hover-dropdown .dropdown-menu {
    display: block;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: 0.2s ease;
    margin-top: 0;
    top: 100%;
    left: 0;
    }
    .carousel-item img {
}
    .category-img {
    width: 80px;
    height: 80px;
}

@media (min-width: 768px) {
    .category-img {
        width: 120px;
        height: 120px;
    }
}
.product-img {
    width: 100%;
    height: 100%;
    aspect-ratio: 3/4; /* same height for all */
    object-fit: cover; /* keeps image ratio without stretching */
}


      .size-option input {
      display: none;
    }

    .size-option label {
      padding: 10px 20px;
      border: 1px solid #ccc;
      cursor: pointer;
      margin-right: 8px;
      font-size:12px;
      transition: 0.2s;
    }

    .size-option input:checked + label {
      background: #000;
      color: #fff;
      border-color: #000;
    }
    
.color-circle {
    transition: 0.2s ease;
}

.color-btn.active .color-circle {
    border: 2px solid #000 !important;
    transform: scale(1.1);
}
   
</style>
<x-layout>
    <x-slot:title>
        Riwag Center
    </x-slot>
        <head class="container-fluid">
            <div class="bg-light text-black py-2">
                <p class="text-center py-0 my-0 fw-bold">{{$contant->text}}</p>
            </div>
             <div class="d-lg-none d-block">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <div class="d-flex justify-content-between align-items-center w-100">
                    <img src="{{asset($logo->image ?? '')}}" alt="" width="100" height="58">
                     <div class="g-3 align-items-center d-flex">
                        <button type="button" class="border-0 bg-white" data-bs-toggle="offcanvas" data-bs-target="#login">
                        <i class="bi mx-1 bi-person-circle font" style="font-weight:300;font-size:33px;"></i>
                        </button>
                         
                        <button type="button" class="border-0 bg-white" data-bs-toggle="offcanvas" data-bs-target="#store">
                        <i class="bi mx-1 bi-bag font" style="font-weight:300;font-size:30px"></i>
                        </button>
                        <button class="navbar-toggler" type="button" class="border-dark border-0 " data-bs-toggle="offcanvas" data-bs-target="#listgroup">
                            <span class="navbar-toggler-icon text-black border-0 "></span>
                        </button>
                        </div>
                    </div>
                     
                </nav>
            </div>
            <div class="d-none d-lg-block">
                <div class="mx-3 mt-3 d-flex justify-content-between align-items-center">
                    <img src="{{asset($logo->image ?? '')}}" alt="" width="100" height="58">                
                    <div class="g-4">
                        <button type="button" class="border-0 bg-white" data-bs-toggle="offcanvas" data-bs-target="#login">
                        <i class="bi mx-1 bi-person font" style="font-weight:300;font-size:33px;"></i>
                        </button>
                            <button type="button" class="border-0 bg-white" >
                            <i class="bi mx-1 bi-suit-heart font" style="font-weight:300;font-size:28px"></i>
                            </button>
                        <button type="button" class="border-0 bg-white" data-bs-toggle="offcanvas" data-bs-target="#store">
                        <i class="bi mx-1 bi-cart3 font" style="font-weight:300;font-size:30px"></i>
                        </button>
                
                    </div>
            </div>
           

                  
            </div>
            <div class="offcanvas offcanvas-start py-0 px-0 m-0" id="listgroup">
                <div class="offcanvas-header bg-dark text-white px-3 py-2">
                    <h5 class="offcanvas-title" style="font-weight:400;font-size:14px;">Menu</h5>
                    <button type="button" class="btn-close shadow-none bg-white"  data-bs-dismiss="offcanvas"></button>

                </div>
                <ul class="list-group rounded-0 border-0">
                    @foreach($title as $product)
                    <a href="{{ url('collections/' . Str::slug($product->text))  }}" class="text-decoration-none text-white border-bottom">
                    <li class="list-group-item" style="font-size:14px">{{$product->text}}</li>
                    </a>
                    @endforeach
                </ul>
            </div>
            <div class="offcanvas offcanvas-end" id="store">
                    <div class="container">

                        <div class="offcanvas-header">
                            <h6 class="offcanvas-title" style="font-weight:400;">Store Cart<br>
                            <span style="font-size:12px">0 item</span></h6>
                            <button type="button" class="btn-close shadow-none"  data-bs-dismiss="offcanvas"></button>
                        </div>
                        <div class="offcanvas-body">
                                <p style="font-size:12px" class="text-center my-4">You cart is empty</p>
                                    <div class="form-group d-grid mb-3">
                                    <button type="submit" class="btn btn-outline-dark rounded-0 text-center  text-uppercase" style="
                                    font-weight:500;
                                    font-size:15px;
                                    padding:10px 15px;"
                                    >continue shopping</button>
                                </div>                        
                            </div>
                        </div>

            </div>
            <div class="offcanvas offcanvas-end" id="login">
                    <div class="container">

                        <div class="offcanvas-header">
                            
                            <h5 class="offcanvas-title" style="font-weight:400;">
                                @if(Auth::check())
                                    Hi, {{Auth::user()->name ?? 'Every Body'}} 
                                @else
                                    Login 
                                @endif
                            </h5>
                            <button type="button" class="btn-close shadow-none"  data-bs-dismiss="offcanvas"></button>
                        </div>
                        <div class="offcanvas-body">
                            @if(Auth::check())
                            <div class="container px-3">
                                <ul class="list-group border-0 ">
                                    <a href="#" class="text-decoration-none text-white border-bottom">
                                    <li class="list-group-item" style="font-size:13px">Account Details</li>
                                    </a>
                                        <a href="#" class="text-decoration-none text-white border-bottom">
                                    <li class="list-group-item" style="font-size:13px">Addresses</li>
                                    </a>
                                        <a href="#" class="text-decoration-none text-white border-bottom">
                                    <li class="list-group-item" style="font-size:13px">Reset your password</li>
                                    </a>
                                    <a href="{{route('Auth.Logout')}}" class="text-decoration-none text-white border-bottom">
                                    <li class="list-group-item" style="font-size:13px">logout</li>
                                    </a>
                                </ul>
                            </div>
                            @else
                            <form action="{{route('login.check')}}" method="post">
                                @csrf
                                <div class="form-group mb-3 ">
                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Email <span class="text-danger">*</span></label>
                                    <input type="email" value="{{old('email')}}" name="email" class="form-control rounded-0 form-input text-muted " placeholder="Email Address " style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Password <span class="text-danger">*</span></label>
                                        <input type="password" value="{{old('password')}}" name="password" class="form-control rounded-0 form-input text-muted" placeholder="Password " style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group d-grid mb-3 ">
                                    <button type="submit" class="btn btn-dark rounded-0 text-center text-uppercase" style="
                                    font-weight:500;
                                    padding:10px 15px;"
                                    >Log in</button>
                                </div>
                            </form>

                                <div class="text-center mb-3 ">
                                    <a href="{{route('login.index')}}" class="text-black text-decoration-none small border-bottom border-1  border-black" style="font-size:12px;font-weight:400;text-align:center;">Forgot your password?</a>
                                </div>
                                    <div class="form-group d-grid mb-3">
                                    <a href="{{route('login.index')}}" class="btn btn-outline-dark rounded-0 text-center  text-uppercase" style="
                                    font-weight:500;
                                    font-size:15px;
                                    padding:10px 15px;"
                                    >Create Account</a>
                                </div>   
                            @endif

                            </div>
                        </div>

            </div>
            <div class="d-none d-xl-block">
                <div class="bg-black text-white ">
                    <div class="col-8 mx-auto py-1">
                        <div class="btn-group d-flex my- justify-content-around ">
                                @php
                            $filteredTitles = $title->whereIn('type', ['top_navbar']);
                                @endphp
                            @foreach($filteredTitles as $nav)
                             @if($nav->type === 'top_navbar' || $nav->type === 'both_side')
                                @if($nav->text === 'Collections')
                                <div class="dropdown hover-dropdown d-inline-block">
                                
                                @endif
                                <a href="{{ $nav->text === 'Collections' 
                                ? url('/collections/all') 
                                : url('collections/' .  Str::slug($nav->text))  }}" class="btn btn-black text-white text-uppercase" style="font-size:15px;font-weight:500;">{{$nav->text}}</a>
                                @if($nav->text === 'Collections')
                                <ul class="dropdown-menu rounded-0 ">
                                    <div class="container ">
                                        
                                        @foreach($title as $str)
                                        <li class="border-bottom py-1"><a href="{{ url('collections/' . Str::slug($str->text))  }}" class="dropdown-item" style="font-size:12px">{{$str->text}}</a></li>
                                        @endforeach
                                    </div>
                                </ul>
                                </div>
                                @endif
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- carousel start -->
          
           <div class="container-fluid my-4 " style="color: #999999;">
            <a href="/" class="text-decoration-none text-muted me-2" style="font-size:12px;font-weight:500">Home</a>>
            <a href="/collections/all" class="text-decoration-none text-muted ms-2" style="font-size:12px;font-weight:500">Product</a>
           </div>
        </head>
        <section>
            <input type="hidden" name=""id="product_price" value="{{$products->variants->value('discount_price')}}">
            <script>
                $(document).ready(function () {

                    function updateTotal() {
                    let input = parseInt($('#tour').val()) || 1;
                    let price = parseFloat($('#product_price').val()) || 0;

                    let total = input * price;
                    $('#subtotal').text(total.toFixed(2));
                    }
                    $('#tour').on('input', updateTotal);

                    $('#plus').on('click', function () {
                        let input = parseInt($('#tour').val()) || 1;
                        $('#tour').val(input);
                        updateTotal();
                    });

                    $('#addition').on('click', function () {
                        let input = parseInt($('#tour').val()) || 1;

                        if (input > 1) {
                            $('#tour').val(input - 1);
                            updateTotal();
                        }
                    });
                    function updateStock() {
                    let color = $('#selected_color').val();
                    let size = $('#selectedSize').text();
                    let product_id = {{ $products->id }};
                    let discount = $('#discount_price').val();


                    $.ajax({
                        url: '/get-stock',
                        type: 'GET',
                        data: {
                            product_id: product_id,
                            color: color,
                            size: size
                        },
                        success: function (res) {

                            if (res.stock !== null) {

                                $('#stock').text(res.stock);
                                $('#discount_price').text(res.price);
                                $('#product_price').val(res.price);
                                $('.loo').text('In stock');

                                $('#id').val(res.id);
                                $('#tour').attr('max', res.stock);
                                if (res.color) {
                                $('#selected_color').val(res.color);
                                $('#selectColor').text(res.color);
                                }
                                if (res.stock <= 0) {
                                    $('#stock').text('Out of stock');
                                    $('.loo').text('Out of stock');
                                    $('#plus').prop('disabled', true);
                                } else {
                                    $('#plus').prop('disabled', false);
                                }

                            } else {
                                $('#stock').text('Out of stock');
                                $('.loo').text('Out of stock');
                                $('#plus').prop('disabled', true);
                            }
                        }
                    });
                }
                    // Color selection (single clean handler)
                    $('.color-btn').on('click', function () {
                        let color = $(this).data('color');

                        $('#selected_color').val(color);
                        $('#selectColor').text(color);

                        $('.color-circle').css('border', '2px solid #ccc');
                        $(this).find('.color-circle').css('border', '2px solid #000');
                        updateStock();
                    });

                    // Size selection
                    $('.size-radio').on('change', function () {
                        $('#selectedSize').text($(this).val());
                        updateStock();
                    });

                    // Default selected size
                    let defaultSize = $('.size-radio:checked').val();
                    if (defaultSize) {
                        $('#selectedSize').text(defaultSize);
                    }

                });
            </script>
                        <div class="px-3 my-4 row g-3">
                            <div class="col-md-7">
                                <div class="card bg-white rounded-0 border-0 h-100">
                                    <div class="carousel carousel-dark slide" id="firstImages"  data-bs-touch="true" data-bs-ride="carousel" >
                                    
                                        <div class="carousel-inner">
                                        
                                            @foreach($products->images ?? [] as $str)
                                            <div class="carousel-item {{ $loop->first ? 'active' : ''}}">
                                            <img src="{{ asset($str->img_path) }}" alt=""
                                            loading="lazy"
                                            style="overflow:hidden;"
                                            class="mt-0 rounded-0 product-img w-100">
                                            </div>
                                            @endforeach
                                        
                                        </div>
                                        <button   class="carousel-control-prev" type="button" data-bs-target="#firstImages" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon " aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        
                                        <button   class="carousel-control-next " type="button" data-bs-target="#firstImages" data-bs-slide="next">
                                            <span class="carousel-control-next-icon " aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>

                                        </button>
                                            
                                    </div>
                                    <div class="card-img-overlay m-0 p-0">
                                           @php 
                                                $discount=0;
                                                if($products->price > 0 && $products->variants->value('discount_price')){
                                                    $discount=(($products->price - $products->variants->value('discount_price')) / $products->price)*100;
                                                }
                                            @endphp
                                        <span class="bg-danger text-white rounded-0 px-2" style="font-size:12px;">-{{round($discount)}}%</span>
                                    </div>
                                </div>
                            </div>
                         
                            <div class="col-md-5">
                                <div class="row">
                                <div class="col-md-1"></div>
                                <div class="col-md-11">                               
                                <h2 style="font-size:24px">{{$products->product_name}}</h2>
                                <p class="text-muted mt-4 mb-1" style="font-size:13px"><span class="me-2">Vendor:</span> {{$products->vendor}}</p>
                                <p class="text-muted my-2" style="font-size:13px"><span class="me-2">Availability:</span> <span class=".loo">In Stock</span></p>
                                <p class="text-muted my-2" style="font-size:13px"><span class="me-2">Product Type:</span></p>
                                <p class="text-danger my-3 p-stock" style="font-size:12px">
                                    Please hurry! Only <span id="stock">{{$products->variants->value('stock')}}</span> left in stock
                                </p>
                                <h5 class="my-4"><span style="text-decoration:line-through;" class="me-2">Rs.{{number_format($products->price,2)}}</span> <span class="text-danger" id="discount_price">Rs.{{number_format($products->variants->value('discount_price'),2)}}</span></h5>
                                
                                @if($products->variants->value('color'))
                                    <p class="text-muted my-2 mt-3" style="font-size:13px"><span class="me-2">Color: <span id="selectColor">{{$products->variants->value('color')}}</span></p>
                                    @php
                                    $colors=$products->variants->pluck('color')->unique();
                                    @endphp
                                    
                                    @foreach($colors as $color)
                                    <button type="button"
                                            class="border-0 bg-white color-btn"
                                            data-color="{{ $color }}"
                                            style="margin:3px;">
                                        
                                        <div class="color-circle"
                                            style="
                                                background: {{ $color }};
                                                width:30px;
                                                height:30px;
                                                border-radius:50%;
                                                border:2px solid #ccc;
                                            ">
                                        </div>
                                    </button>
                                    @endforeach
                                    <input type="hidden" name="color" id="selected_color">
                                @endif

                                    <p class="text-muted my-2" style="font-size:13px"><span class="me-2">Size: <span id="selectedSize">{{$products->variants->value('size')}}</span></p>
                                    <div class="d-flex size-option">
                                        @php
                                        $size=$products->variants->pluck('size')->unique();
                                        @endphp
                                            @foreach($size  as $total)
                                        <div>
                                            <input type="radio" name="size" class="size-radio" id="{{$total}}" value="{{$total}}" {{ $loop->first ? ' checked ' :''}}>
                                            <label for="{{$total}}">{{$total}}</label>
                                        </div>
                                            @endforeach
                                            
                                    </div>

                                    <p class="text-muted my-2 mt-3" style="font-size:13px"><span class="me-2">Quantity:</p>

                                    <form action="/checkout" method="post">
                                        @csrf
                                    <div class="input-group d-flex align-item-center w-50">
                                        <button type="button" id="addition" class="input-group-text" >-</button>
                                        <input type="number" class="form-control text-center rounded-0" min="1" max="" name="tour" value="1" id="tour">
                                        <button type="button" id="plus" class="input-group-text">+</button>
                                    </div>
                                    <p class="text-muted my-2 mt-3" style="font-size:13px"><span class="me-2">Subtotal: Rs.

                                        <span id="subtotal"  data-price="{{ $products->variants->value('discount_price') }}">{{number_format($products->variants->value('discount_price'),2)}}</span></p>

                                    <div class="form-group mb-2">
                                         <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Input Text</label>
                                    <input type="text" value="{{old('text')}}" name="text" class="form-control rounded-0 form-input text-muted " placeholder="Email Address " style="padding:10px 15px;font-size:13px; ">
                                    </div>
                                    <div class="form-group mb-2">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Input File</label>
                                        <input type="file" value="{{old('file')}}" name="file" class="form-control rounded-0 form-input text-muted "
                                         style="padding:10px 15px;font-size:13px; ">
                                    </div>
                                    <div class="d-flex mb-2">
                                        <button type="button" class="btn btn-dark rounded-0 w-100 me-3" style="padding:10px 15px;font-size:16px; ">Add to Chart</button>
                                        <button type="button" class="btn btn-outline-dark rounded-circle px-3 d-flex align-items-center"><span class="bi bi-heart"></span></button>
                                    </div>
                                
                                    @csrf
                                    <input type="hidden" name="variant_id" id="id" >
                                    <input type="hidden" name="product_id" value="{{$products->id}}" >
                                <div class="d-grid mb-3">
                                        <button type="submit" class="btn bg-info text-white rounded-0 " style="padding:10px 15px;font-size:13px; ">Buy it Now</button>
                                </div>
                                </form>
                                <p style="font-size:13px"><i class="bi bi-eye me-2"></i> 10 customers are viewing this product</p>
                                </div>
                                </div>
                            </div>
                        </div>                       

        </section>
        <footer>
            <div class="container-fluid mt-3 px-3 py-4 bg-black text-white">
                <div class="row mx-2">
                    <div class="col-md-4">
                        <div class="d-flex flex-column gap-3">
                            <h6 class="text-uppercase mb-3">Quick Links</h6>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">Farish Shalwar</span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">Sales 25</span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">collections</span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">Articiles Under 2990</span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">bed sheet</span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">contact</span></a>
                        </div>
                    </div>
                    <div class="col-md-3">
                            <div class="d-flex flex-column gap-3">
                            <h6 class="text-uppercase my-3">policy pages</h6>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">contact information</span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">privacy Policy </span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">exchange policy </span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">shipping policy </span></a>
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:13px;"><span class="text-light">terms of service</span></a>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex flex-column gap-3">
                            <h6 class="text-uppercase my-3">Newsletter sign up</h6>
                            <span style="font-size:13px; color:light" >Sign up for exclusive update, new arrivals & inside only discounts</span>
                                <div class="d-flex gap-2 mb-3">
                                    <input type="text" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light " placeholder="Enter your email address " 
                                    style="padding:10px 15px;border:1px solid #cfcfcf;font-size:13px; ">
                                    <button type="submit" class="btn bg-white text-black rounded-0 text-uppercase px-5 py-2" style="font-size:15px; font-weight:500;">Submit</button>
                                </div>
                        </div>
                    </div>
                </div>                      
            </div>
            <div class="container-fluid mb-2 p-5 bg-dark text-center">
                    <span style="font-size:13px;color:#cfcfcf">Developed by ArmanService. All copyrights Reserved. Powered By riwagbymuneeb.com</span>
                </div>
        </footer>
       
</x-layout>