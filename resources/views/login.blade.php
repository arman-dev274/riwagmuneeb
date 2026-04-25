<style>
    body{
        width:100%;
    }
    .font:hover{
    transform:translateY(-10px) scale(1.05);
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
        vertical-align:underline;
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
                <nav class="navbar navbar-expend-lg navbar-light">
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
                    <a href="#" class="text-decoration-none text-white border-bottom">
                    <li class="list-group-item" style="font-size:14px">Home</li>
                    </a>
                        <a href="#" class="text-decoration-none text-white border-bottom">
                    <li class="list-group-item" style="font-size:14px">Farshi Shalwar</li>
                    </a>
                        <a href="#" class="text-decoration-none text-white border-bottom">
                    <li class="list-group-item" style="font-size:14px">Sale 25</li>
                    </a>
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
                            
                            <h5 class="offcanvas-title" style="font-weight:400;">Login</h5>
                            <button type="button" class="btn-close shadow-none"  data-bs-dismiss="offcanvas"></button>
                        </div>
                        <div class="offcanvas-body">
                            <form action="{{route('login.check')}}" method="post">
                                @csrf
                                <div class="form-group mb-3 ">
                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Email <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control rounded-0 form-input text-muted " placeholder="Email Address " style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Password <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control rounded-0 form-input text-muted" placeholder="Password " style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group d-grid mb-3 ">
                                    <button type="submit" class="btn btn-dark rounded-0 text-center text-uppercase" style="
                                    font-weight:500;
                                    padding:10px 15px;"
                                    >Log in</button>
                                </div>
                            </form>
                                <div class="text-center mb-3 ">
                                    <a href="#" class="text-black text-decoration-none small border-bottom border-1  border-black" style="font-size:12px;font-weight:400;text-align:center;">Forgot your password?</a>
                                </div>
                                    <div class="form-group d-grid mb-3">
                                    <button type="submit" class="btn btn-outline-dark rounded-0 text-center  text-uppercase" style="
                                    font-weight:500;
                                    font-size:15px;
                                    padding:10px 15px;"
                                    >Create Account</button>
                                </div>                        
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
        </head>
        <section>
            <div class="container my-5 pb-5 text-black">
                <p class="my-4 text-secondary" style="font-size:12px;font-weight:400">Home > Account</p>
                <h5 class="text-uppercase my-5">Sign in</h5>
                <div class="row mb-5">
                    <div class="col-md-6">
                        <div class="col-10 my-5">
                            <h6 style="font-size:15px" class=" my-4">Login</h6>
                            <p style="font-size:12px" class="">Please the your enter and password below to access to account</p>
                            <form action="{{route('login.check')}}" method="post">
                                @csrf
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li style="font-size:12px;">{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="form-group mb-3 ">
                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Email <span class="text-danger">*</span></label>
                                    <input type="email" value="{{old('email')}}" name="email" class="form-control rounded-0 form-input text-muted "  style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Password <span class="text-danger">*</span></label>
                                        <input type="password" value="{{old('password')}}" name="password" class="form-control rounded-0 form-input text-muted" style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                    <button type="submit" class="btn btn-outline-dark px-5 rounded-0 text-center text-uppercase" style="
                                    font-size:15px;
                                    font-weight:500;
                                    padding:10px 15px;"
                                    >Sign in</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-6 bg-light">
                        <div class="container my-5 px-5">
                               <h6 style="font-size:15px" class=" my-4">Register</h6>
                            <p style="font-size:12px" class="">Please register below to create an account</p>
                             @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li style="font-size:12px;">{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @session('success')
                                <div class="alert alert-success" style="font-size:12px">{{$value}}</div>
                                @endsession
                            <form action="{{route('login.store')}}" method="post">
                                @csrf
                                  <div class="form-group mb-3 ">
                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">First name <span class="text-danger">*</span></label>
                                    <input type="text" value="{{old('firstname')}}" name="firstname" class="form-control rounded-0 form-input text-muted "  style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Last name <span class="text-danger">*</span></label>
                                        <input type="text" value="{{old('lastname')}}" name="lastname" class="form-control rounded-0 form-input text-muted" style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Your Email Address<span class="text-danger">*</span></label>
                                    <input type="email" value="{{old('email')}}" name="email" class="form-control rounded-0 form-input text-muted "  style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Your Password <span class="text-danger">*</span></label>
                                        <input type="password" value="{{old('password')}}" name="password" class="form-control rounded-0 form-input text-muted" style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                    <button type="submit" class="btn mt-4 btn-dark px-5 rounded-0 text-center text-uppercase" style="
                                    font-size:15px;
                                    font-weight:500;
                                    padding:10px 15px;"
                                    >Create an account</button>
                                </div>
                            </form>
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
                            <a href="#" class="text-decoration-none text-white text-capitalize" style="font-size:33px;"><span class="text-light">Farish Shalwar</span></a>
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