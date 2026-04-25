<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="icon" type="image/jpeg" href="https://smhaccessories.co/cdn/shop/files/2_f8985807-6a21-473c-9e75-0bfb30a9a225.jpg?v=1740235926&width=64">
    <link rel="shortcut icon" href="https://smhaccessories.co/cdn/shop/files/2_f8985807-6a21-473c-9e75-0bfb30a9a225.jpg?v=1740235926&width=64">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <style>

        .sidebar {
            min-height: 100vh;
            max-height: auto;
            background-color: #1c1c1c;
            padding-top: 20px;
        }
        .sidebar a {
            color: #ddd;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            border-radius: 5px;
        }
        .sidebar a:hover {
            background-color: #2a2a2a;
        }
       

    </style>
</head>
<body class="w-100 bg-black text-white">

        <div class="w-100 bg-dark d-md-none d-block">
            <div class="d-flex justify-content-between align-items-center px-4">
            <a href="#"></a>
            <div class="">
                <div class="border-success border px-2">
                <a href="#" data-bs-target="#demo" data-bs-toggle="offcanvas">
                    <i class="bi bi-list fs-1 text-success"></i>
                </a>
                </div>
            </div>      
            </div>
        </div>
        <div class="offcanvas offcanvas-start bg-dark" id="demo">
            <div class="offcanvas-header">
                <button type="button" class="btn-close btn-reset bg-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="list-group">
                    <li class="list-group-item"><a href="#" class="text-decoration-none text-dark" > Dashboard</a></li>
                    <li class="list-group-item"><a href="{{route('admin.images')}}" class="text-decoration-none"style="color:black;">Images </a></li>
                </ul>
                   
            </div>
        </div>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
            <nav class="col-md-2 sidebar d-none d-md-block">
            <h4 class="text-center text-light">Partners</h4>
            <a href="#" class="rounded-3" style="color:white;background-color:black;">Dashboard</a>
            <a href="{{route('product.index')}}"> Product </a>
            <a href="{{route('category.index')}}"> Category</a>
            <a href="{{route('admin.images')}}"> Images</a>
            <a href="{{route('headings')}}"> Text</a>
            <a href="#">Partners </a>

        </nav>
        
        <!-- Main Content -->
             
                        <main class="col-md-10 content-area">
                    <div class=" p-5 mb-3">
                        <h2 class="text-capitalize">Hi, {{Auth::guard('admin')->user()->name}}</h2>
                        <div class="row g-3">
                        <div class="col-lg-4">
                            <div class="card border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <small class="text-secondary pt-2">Available Balance</small>
                                    <h2 class="text-white ">€0.00</h2>      
                                    <p class="mb-2 small text-success">Ready for withdrawal <i class="bi bi-wallet-fill ms-1"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <small class="text-secondary pt-2 ">Payment Being Cleared</small>
                                    <h2 class="text-white ">€0.00</h2>      
                                    <p class="mb-2 small text-warning">Processing payments <i class="bi bi-clock-fill ms-1"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <small class="text-secondary pt-2">Today Earnings</small>
                                    <h2 class="text-white ">€ 0.00</h2>      
                                    <p class="mb-2 small text-info">Earning Today <i class="bi bi-calendar2-check-fill ms-1"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <small class="text-secondary pt-2">Today Earnings</small>
                                    <h2 class="text-white ">€ 0.00</h2>      
                                    <p class="mb-2 small text-danger">All time earnings <i class="bi bi-graph-up-arrow ms-1"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <small class="text-secondary pt-2">Pending Bookings</small>
                                    <h2 class="text-white ">1</h2>      
                                    <p class="mb-2 small text-success">Awaiting confirmation <i class="bi bi-wallet-fill ms-1"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <small class="text-secondary pt-2">Completed Services</small>
                                    <h2 class="text-white ">0</h2>      
                                    <p class="mb-2 small text-secondary">Successfully Completed <i class="bi bi-check-circle-fill ms-1"></i></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="card border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <small class="text-secondary pt-2">Total Payout</small>
                                    <h2 class="text-white ">€ 340.00</h2>      
                                    <p class="mb-2 small text-warning">Total paid out <i class="bi bi-cash-stack ms-1"></i></p>
                                </div>
                            </div>
                        </div>
                            <div class="col-lg-12">
                            <div class="card text-center border-0 bg-dark rounded-4">
                                <div class="card-body">
                                    <h5 class="text-white mb-0">Partner Account</h5>   
                                    <small class="small text-secondary">Partner Amount</small>
                                    <p class="mt-2 text-secondary"> <small>20% Revenue Share </small></p>   
                                    <div>
                                        <button type="button" class="btn btn-sm" style="background-color:  #3bf05fff "><i class="bi bi-pen"></i> Edit Profile</button>
                                    <button type="button" class="btn btn-sm border-1 border-white text-white fw-bold" 
                                    style=" background-color: #302f2fff;"><i class="bi bi-lock"></i> Change Password</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
