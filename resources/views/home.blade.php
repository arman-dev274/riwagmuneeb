<style>
    .font{
        transition: transform 0.2s ease;
    }
    .font:hover{
    transform: scale(1.2);
    }
    .button i {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    }

    .button i:hover {
    font-size: 38px;
    }
    .btn-i:hover{
        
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
    .carousel-item img{
        height:510px;      
        width:auto; 
        overflow:hidden;
        max-width:100%;
        background-position:center;
        background-size:cover;  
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
  .category-text {
    width: 80px;
    font-size:10px;
}

@media (min-width: 768px) {
    .category-text {
        width: 110px;
        font-size:13px;
    }
}
    .category-img {
    width: 80px;
    height: 80px;
}

@media (min-width: 768px) {
    .category-img {
        width: 105px;
        height: 105px;
    }
}
.product-img {
    width: 100%;
    aspect-ratio: 3/4; /* same height for all */
    object-fit: cover; /* keeps image ratio without stretching */
    object-position: center;
    display: block;
}
.card {
    background: #fff;
    border: 1px solid #eee;
    transition: 0.3s;
    overflow: hidden;
    position: relative;
}


/* Zoom on hover */
.card:hover img {
    transform: scale(1.05);
}
/* Show on hover */
.card:hover .quick-btn {
    bottom: 20px;
}

/* Icons */
.icons {
    position: absolute;
    right: -40px;
    top: 10px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    transition: 0.3s;
}

.icons i {
    background: #fff;
    padding: 8px;
    border-radius: 50%;
    cursor: pointer;
}

.card:hover .icons {
    right: 10px;
}
.btn-i span {
    max-width: 0;
    overflow: hidden;
    white-space: nowrap;
    display: inline-block;
    opacity: 0;
    transition: all 1.2s ease;
}
.custom-close {
  background-color: #000;
  opacity: 1;
}

.custom-close:hover {
  opacity: 0.75;
}
.custom-close {
  position: absolute;
  top: -10px;
  right: -10px;
}
.btn-i:hover span {
    max-width: 150px; /* adjust as needed */
    opacity: 1;
    margin-right: 6px;
}
   .size-option input {
      display: none;
    }
    .button-dark{
        background-color:white;
        color:black;
        border:1px solid black;
    }
    .button-dark:hover{
        background-color:black;
        color:white;
        border:1px solid white;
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
    
    
    
</style>

<x-layout>

    <x-slot:title>
        Riwag Center
    </x-slot>
        <head class="container-fluid">
            <div class="bg-light text-black py-2">
                <p class="text-center py-0 my-0 fw-bold">{{$delivery->text}}</p>
            </div>
             <div class="d-lg-none d-block">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <div class="d-flex justify-content-between align-items-center w-100">
                    <img src="{{asset($logo->image ?? '') }}" alt="" width="100" height="58">
                     <div class="g-3 align-items-center d-flex">
                        <button type="button" class="border-0 bg-white button" data-bs-toggle="offcanvas" data-bs-target="#login">
                        <i class="bi mx-1 bi-person-circle font" style="font-weight:300;font-size:33px;"></i>
                        </button>
                         
                        <button type="button" class="border-0 bg-white button" data-bs-toggle="offcanvas" data-bs-target="#store">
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
                        <button type="button" class="border-0 bg-white button" data-bs-toggle="offcanvas" data-bs-target="#login">
                        <i class="bi mx-1 bi-person font" style="font-weight:300;font-size:33px;"></i>
                        </button>
                            <button type="button" class="border-0 bg-white button" >
                            <i class="bi mx-1 bi-suit-heart font" style="font-weight:300;font-size:28px"></i>
                            </button>
                        <button type="button" class="border-0 bg-white button" data-bs-toggle="offcanvas" data-bs-target="#store">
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
                     @foreach($title as $str)
                    <a href="{{ url('collections/' . Str::slug($str->text))  }}" class="text-decoration-none text-white border-bottom">
                    <li class="list-group-item" style="font-size:14px">{{$str->text}}</li>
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
          
                <div class="carousel carousel-dark slide" id="firstImages"  data-bs-touch="true" data-bs-ride="carousel" >
                    <div class="carousel-indicators ">
                        @foreach($image as $str)
                        <button type="button" 
                        data-bs-target="#firstImages" 
                        data-bs-slide-to="{{$loop->index}}" 
                        style="width:11px;height:11px;" 
                        class="{{$loop->first ? 'active' : ''}} rounded-circle" 
                        aria-current="{{$loop->first ? 'true' : 'false'}}" 
                        aria-label="Slide {{$loop->iteration}}">
                        </button>
                        @endforeach
                        
                    </div>
                    <div class="carousel-inner">
                        @foreach($image as $str)
                        <div class="carousel-item {{$loop->first ? 'active' : ''}} ">
                            <picture>
                                <source srcset="{{ asset($str->mob_img) }}" media="(max-width: 767px)">
                                <img src="{{ asset($str->image_path) }}" class="w-100" alt="">
                            </picture>
                        </div>
                        @endforeach
                        
                    </div>
                    <button   class="carousel-control-prev" type="button" data-bs-target="#firstImages" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark text-white border border-white rounded-circle" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    
                    <button   class="carousel-control-next " type="button" data-bs-target="#firstImages" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark text-white border border-white rounded-circle" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>

                    </button>
                               
                </div>
        </head>
        <section>
            <div class="container mt-4 mb-5">
                <div class="d-flex flex-norap gap-4 text-uppercase overflow-auto">
                    @foreach($title as $str)
                    @if($str->image)
                    <div class="col-auto">
                        <a class="text-decoration-none" href="{{ url('collections/'. Str::slug($str->text)) }}">
                            <img src="{{asset($str->image)}}" class="border border-2 img2 border-black  rounded-circle category-img"
                            style="padding:2px;"
                            alt="" >
                            <p class="text-center text-black mt-2 category-text" style=" font-weight:400">{{$str->text}}</p>
                        </a>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </section>
        
        <section>
            @foreach($category as $cate)
            <div class="container my-5">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 border-top border-black border-2"></div>
                    <h5 class="px-5">{{$cate->name}}</h5>
                    <div class="flex-grow-1 border-top border-black border-2"></div>
                </div>
                <div class="row mt-5">
                    <script>
                    $('.quick-btn').click(function(){
                        alert('Quick Add clicked!');
                    });
                    </script>
                    @foreach($cate->product_id as $asdf)
                        @foreach($product as $str)
                        @if($asdf == $str->id)
                                @php 
                                    $discount=0;
                                    if($str->price > 0 && $str->variants->value('discount_price')){
                                        $discount=(($str->price - $str->variants->value('discount_price')) / $str->price)*100;
                                    }
                                @endphp
                                <input type="hidden" id="product_price{{$loop->index}}" value="{{$str->variants->value('discount_price')}}">
                                <input type="hidden" id="product_id{{$loop->index}}" value="{{$str->id}}">

                                <script>
                                        $(document).ready(function () {

                                            function updateTotal(index) {
                                                let input = parseInt($('#tour' + index).val()) || 1;
                                                let price = parseFloat($('#discount_price' + index).val()) || 0;

                                                let total = input * price;
                                                $('#subtotal' + index).text(total.toFixed(2));
                                            }

                                            $('[id^="tour"]').on('input', function () {
                                                let index = $(this).attr('id').replace('tour', '');
                                                updateTotal(index);
                                            });

                                            $('[id^="plus"]').on('click', function () {
                                                let index = $(this).attr('id').replace('plus', '');
                                                let input = parseInt($('#tour' + index).val()) || 1;

                                                $('#tour' + index).val(input + 1);
                                                updateTotal(index);
                                            });

                                            $('[id^="addition"]').on('click', function () {
                                                let index = $(this).attr('id').replace('addition', '');
                                                let input = parseInt($('#tour' + index).val()) || 1;

                                                if (input > 1) {
                                                    $('#tour' + index).val(input - 1);
                                                    updateTotal(index);
                                                }
                                            });

                                            function updateStock(index) {
                                                let color = $('#selected_color' + index).val();
                                                let size = $('.size-radio[data-index="' + index + '"]:checked').val();
                                                let product_id = $('#product_id' + index).val();
                                                let discount = $('#discount_price' + index).val();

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
                                                            $('#stock' + index).text(res.stock);
                                                            $('#discount_price' + index).text(res.price);
                                                            $('#product_price' + index).val(res.price);
                                                            $('#var' + index).val(res.id);

                                                            if (res.stock <= 0) {
                                                                $('#plus' + index).prop('disabled', true);
                                                            } else {
                                                                $('#plus' + index).prop('disabled', false);
                                                            }

                                                        } else {
                                                            $('#stock' + index).text('Out of stock');
                                                            $('#plus' + index).prop('disabled', true);
                                                        }
                                                    }
                                                });
                                            }

                                            $('.color-btn').on('click', function () {
                                                let index = $(this).data('index');
                                                let color = $(this).data('color');

                                                $('#selected_color' + index).val(color);
                                                $('#selectColor' + index).text(color);

                                                updateStock(index);
                                            });

                                            $('.size-radio').on('change', function () {
                                                let index = $(this).data('index');
                                                let size = $(this).val();

                                                $('#selectSize' + index).text(size);

                                                updateStock(index);
                                            });

                                        });
                                </script>
                                
                                <div class="modal modal-xl fade" id="modal{{$str->id}}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content  rounded-0">
                                            <div class="text-end">
                                            <button type="button" class="btn-close bg-white btn-close-dark rounded-0 custom-close" data-bs-dismiss="modal" aria-label="Close"
                                            ></button>
                                            </div>
                                
                                        <div class="modal-body">
                                            <div class="px-3 my-4 row g-3">
                                                <div class="col-md-6">
                                                    <div class="card bg-white rounded-0 border-0 h-100">

                                                        <div class="carousel carousel-dark slide" id="carousel{{$loop->index}}"  data-bs-touch="true" data-bs-ride="carousel" >
                                                        
                                                            <div class="carousel-inner">
                                                            
                                                                @foreach($str->images ?? [] as $image)
                                                                <div class="carousel-item {{ $loop->first ? 'active' : ''}}">
                                                                <img src="{{ asset($image->img_path) }}" alt=""
                                                                loading="lazy"
                                                                style="overflow:hidden;"
                                                                class="mt-0 rounded-0 product-img w-100">
                                                                </div>
                                                                @endforeach
                                                            
                                                            </div>
                                                            <button   class="carousel-control-prev" type="button" data-bs-target="#carousel{{$loop->index}}" data-bs-slide="prev">
                                                                <span class="carousel-control-prev-icon " aria-hidden="true"></span>
                                                                <span class="visually-hidden">Previous</span>
                                                            </button>
                                                            
                                                            <button   class="carousel-control-next " type="button" data-bs-target="#carousel{{$loop->index}}" data-bs-slide="next">
                                                                <span class="carousel-control-next-icon " aria-hidden="true"></span>
                                                                <span class="visually-hidden">Next</span>

                                                            </button>
                                                                
                                                        </div>
                                                        <div class="card-img-overlay m-0 p-0">
                                                            <span class="bg-danger text-white rounded-0 px-2" style="font-size:12px;">-{{round($discount)}}%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-1"></div>
                                                <div class="col-md-5">
                                                    <h2 style="font-size:24px">{{$str->product_name}}</h2>
                                                    <p class="text-muted mt-4 mb-1" style="font-size:13px"><span class="me-2">Vendor:</span> {{$str->vendor}}</p>
                                                    <p class="text-muted my-2" style="font-size:13px"><span class="me-2">Availability:</span> @if($str->stock) In Stock @else Out of Stock @endif</p>
                                                    <p class="text-muted my-2" style="font-size:13px"><span class="me-2">Product Type:</span></p>
                                                    <p class="text-danger my-3 p-stock" style="font-size:12px">
                                                            Please hurry! Only <span id="stock{{$loop->index}}">{{$str->variants->value('stock')}}</span> left in stock
                                                        </p>
                                                    <h5 class="my-4"><span style="text-decoration:line-through;" class="me-2">Rs.{{number_format($str->price,2)}}</span> <span class="text-danger" id="discount_price{{$loop->index}}">Rs.{{number_format($str->variants->value('discount_price'),2)}}</span></h5>
                                                    
                                                    <p class="text-muted my-2" style="font-size:13px"><span class="me-2">Size: <span id="selectSize{{$loop->index}}">{{$str->variants->value('size')}}</span></span></p>
                                                    <div class="d-flex w-100 size-option">
                                                        @php 
                                                        $sizese=$str->variants->pluck('size')->unique();
                                                        @endphp
                                                        @foreach($sizese as $size)
                                                        <div>
                                                            <input type="radio" 
                                                            data-index="{{$loop->parent->index}}"
                                                            name="size{{$loop->parent->index}}" 
                                                            class="rounded-0 size-radio" id="size{{$loop->parent->index}}_{{$size}}"
                                                            value="{{$size}}" {{ $loop->first ? ' checked ' :''}}>
                                                            <label for="size{{$loop->parent->index}}_{{$size}}"  class="rounded-0" >{{$size}}</label>
                                                        </div>
                                                        @endforeach
                                                        
                                                    </div>
                                                
                                                    @if($str->variants->value('color'))
                                                        <p class="text-muted my-2 mt-3" style="font-size:13px"><span class="me-2">Color: <span id="selectColor{{$loop->index}}">{{$str->variants->value('color')}} </span></span></p>
                                                            @php
                                                            $colors=$str->variants->pluck('color')->unique();
                                                            @endphp
                                                        
                                                            @foreach($colors as $color)
                                                            <button type="button"
                                                                    class="border-0 bg-white color-btn"
                                                                    data-index="{{$loop->parent->index}}"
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
                                                        <input type="hidden" name="color" id="selected_color{{$loop->index}}">
                                                    @endif
                                                        <p class="text-muted my-2 mt-3" style="font-size:13px"><span class="me-2">Quantity:</p>
                                                        
                                                    <form action="/checkout" method="post">
                                                        @csrf 
                                                        <div class="input-group d-flex align-item-center w-50">
                                                            
                                                            <button type="button" id="addition{{$loop->index}}" class="input-group-text" >-</button>
                                                            <input type="number" class="form-control text-center rounded-0" max="{{$str->stock}}"
                                                            min="1" name="tour" value="1" id="tour{{$loop->index}}">
                                                            <button type="button" id="plus{{$loop->index}}" class="input-group-text">+</button>
                                                        </div>
                                                        
                                                            <input type="hidden" name="variant_id" id="var{{$loop->index}}">
                                                            <input type="hidden" name="product_id" value="{{$str->id}}">
                                                        <p class="text-muted my-2 mt-3" style="font-size:13px"><span class="me-2">Subtotal:
                                                            <span id="subtotal{{$loop->index}}">Rs.{{number_format($str->variants->value('discount_price'),2)}}</span></p>
                                                    
                                                    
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
                                                            <button type="button" class="btn btn-outline-dark rounded-circle px-3 d-flex align-items-center"><span style="font-size:12px"><i class="bi bi-heart"></i></button>
                                                        </div>
                                                    <div class="d-grid mb-3">
                                                            <button type="submit" class="btn bg-info text-white rounded-0 " style="padding:10px 15px;font-size:11px; ">Buy it Now</button>
                                                    </div>
                                                    </form>

                                                    <p style="font-size:13px"><i class="bi bi-eye me-2"></i> 10 customers are viewing this product</p>
                                                </div>
                                            </div>                       

                                        </div>
                                    </div>
                                    </div>
                                    </div>
                                    <div class="col-6 col-md-6 col-lg-4 col-xl-3 ">
                                
                                    <div class="card bg-white rounded-0 border-0 h-100">
                                        <div  class="position-relative">
                                                <img src="{{ asset($str->images->value('img_path')) }}" alt=""
                                                loading="lazy"
                                                style="overflow:hidden;"
                                                class="mt-0  rounded-0 card-img-top product-img">
                                                <a href="{{ route('product',Str::Slug($str->product_name)) }}"
                                                class="btn btn-outline-light text-dark bg-white button-dark border-dark w-100 rounded-0 position-absolute bottom-0 start-0 py-2 text-uppercase"  style="font-size:16px;font-weight:500;z-index: 10;">
                                                    Quick Add
                                                </a>
                                        </div>

                                        <div class="card-img-overlay m-0 p-0">
                                            <span class="bg-danger text-white rounded-0 px-2" style="font-size:12px;">-{{round($discount)}}%</span>
                                            
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn text-black bg-white rounded-pill p-2 btn-i d-flex align-items-center"><span style="font-size:12px">Add to Wishlist</span> <i class="bi bi-heart"></i></button>
                                            </div>
                                            <div class="d-flex justify-content-end mt-2">
                                                <button type="button"
                                                data-bs-target="#modal{{$str->id}}"
                                                data-bs-toggle="modal"
                                                class="btn text-black bg-white rounded-pill p-2 btn-i d-flex align-items-center"><span style="font-size:12px">Quick Add</span> <i class="bi bi-eye"></i></button>
                                            </div>
                                                

                                        </div>

                                        <div class="card-body text-white  d-flex flex-column text-center">
                                            <span style="font-size:11px;" class="text-uppercase text-muted">{{$str->vendor}}</span>
                                            <a href="#" class="text-decoration-none text-black text-uppercase" style="font-size:12px">{{$str->product_name}} <span id="selectColor{{$loop->index}}">  </span></a>
                                        <div class="div">
                                            <span style="text-decoration:line-through;font-size:14px" class="text-black me-3">Rs.{{number_format($str->price,2)}}</span>
                                            <span style="font-size:14px" class="text-danger">Rs.{{number_format($str->variants->value('discount_price'),2)}}</span>
                                        </div>
                                            <div class="mt-auto">

                                        <div class="d-flex justify-content-center g-4">
                                            @if($str->variants->value('color'))
                                            @php 
                                            $colors=$str->variants->pluck('color')->unique()->take(4);
                                            @endphp
                                            @foreach($colors as $color)
                                            <button type="button"
                                                class="border-0 bg-white color-btn"
                                                data-index="{{$loop->parent->index}}"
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
                                            @endif
                                        
                                        </div>
                                        </div>

                                        </div>
                                    </div>
                                
                                </div>
                                @endif
                        @endforeach
                    @endforeach
                     
                </div>
                <div class="text-center mt-4 ">
                    <a href="/collection/{{Str::slug($cate->name)}}" class="btn bg-black text-white rounded-0 py-2 text-uppercase" style="width:230px; font-size:18px;font-weight:500">View All</a>
                </div>
            </div>
            @endforeach
        </section>
        
        <footer>
            <div class="container-fluid px-3 py-4 mt-4">
                <div class="row text-center">
                    <div class="col-md-4">
                        <i class="bi bi-truck" style="font-size:78px"></i>
                        <h3 class="text-capitalize my-3">{{$contant2->location}}</h3>
                        <p style="font-size:12px">{{$contant2->text}}</p>
                    </div>
                    <div class="col-md-4">
                        <i class="bi bi-mouse2" style="font-size:78px"></i>
                        <h3 class="text-capitalize my-3">{{$contant3->location}}</h3>
                        <p style="font-size:12px">{{$contant3->text}}</p>
                    </div>
                    <div class="col-md-4">
                        <i class="bi bi-bag-check" style="font-size:78px"></i>
                        <h3 class="text-capitalize my-3">{{$contant4->location}}</h3>
                        <p style="font-size:12px">{{$contant4->text}}</p>
                    </div>
                </div>
            </div>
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
       <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</x-layout>