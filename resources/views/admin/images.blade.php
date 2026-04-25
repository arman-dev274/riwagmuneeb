<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filament Demo (Bootstrap)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <link type="image/x-icon" rel="icon" href="https://surinamepass.sr/build/assets/logo-4VQWYO01.png">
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
            <a href="#"><img src="https://surinamepass.sr/build/assets/logo-4VQWYO01.png"  alt="suriname pass" width="130"></a>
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
                <img src="https://surinamepass.sr/build/assets/logo-4VQWYO01.png" alt="suriname pass" width="130">
                <button type="button" class="btn-close btn-reset bg-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="list-group">
                    <li class="list-group-item"><a href="{{route('admin.dashboard')}}" class="text-decoration-none text-dark" > Dashboard</a></li>
                    <li class="list-group-item"><a href="#" class="text-decoration-none"style="color:black;">Accomtion </a></li>
                </ul>
                   
            </div>
        </div>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
            <nav class="col-md-2 sidebar d-none d-md-block">
            <h4 class="text-center text-light">Partners</h4>
            <a href="{{route('admin.dashboard')}}">Dashboard</a>
            <a href="{{route('product.index')}}"> Product </a>
            <a href="{{route('category.index')}}"> Category</a>
            <a href="#"  class="rounded-3" style="color:white;background-color:black;"> Images</a>
            <a href="{{route('headings')}}"> Text</a>
            <a href="#">Partners </a>

        </nav>
        
        <!-- Main Content -->
             
                <main class="col-md-10 content-area">
            <div class="d-flex justify-content-between align-items-center my-3 ">
                <h2>Image</h2>
                <button type="button"
                data-bs-target="#exampleModalToggle"
                data-bs-toggle="modal"
                 class="btn btn-secondary text-white rounded-0" style="font-size:14px;font-weight:500">Add Images</button>
            </div>
                <div class="modal  modal-lg fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-secondary  rounded-0 text-white">
                    <div class="modal-header">
                        <h1 class="modal-title " id="exampleModalToggleLabel" style="font-size:16px;">Select the Image</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{route('admin.store')}}" method="post" enctype="multipart/form-data">
                            @csrf 
                              <div class="form-group mb-3 ">
                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Description <span class="text-danger">*</span></label>
                                    <input type="text" value="{{old('name')}}" name="name" placeholder="Enter the postion" class="form-control rounded-0 form-input text-muted"  style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">File <span class="text-danger">*</span></label>
                                        <input type="file" name="image" class="form-control rounded-0 form-input text-muted" style="padding:10px 15px;font-size:13px; ">
                                </div>
                                 <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Mobial Image <span class="text-danger">*</span></label>
                                        <input type="file" name="mob_img" class="form-control rounded-0 form-input text-muted" style="padding:10px 15px;font-size:13px; ">
                                </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-outline-light rounded-0 px-5" style="font-size:14px;">Submit</button>
                        </form>

                    </div>
                    </div>
                </div>
                </div>
                
                @session('success')
                <div class="alert alert-success" style="font-size:13px">
                    {{$value}}
                </div>
                @endsession
                @session('error')
                <div class="alert alert-danger" style="font-size:13px">
                    {{$value}}
                </div>
                @endsession
                @error('name')
                <div class="alert alert-danger" style="font-size:13px">
                    {{$message}}
                </div>
                @enderror
                @error('image')
                <div class="alert alert-danger" style="font-size:13px">
                    {{$message}}
                </div>
                @enderror

            <table class="table table-dark table-striped align-middle">
                <thead>
                    <tr>
                        <th>IMG</th>
                        <th>Mobial Image</th>
                        <th>Loaction</th>
                        <th colspan=2 class="text-center">Update & Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($images as $image)
                    <tr>
                        <td><img src="{{ asset($image->image_path) }}" alt="" width=200></td>
                        <td><img src="{{ asset($image->mob_img) }}" alt="" width=100></td>
                        <td>{{$image->description}}</td>
                        <td class="text-end">
                            <button type="button"
                            data-bs-target="#editModal{{$image->id}}"
                            data-bs-toggle="modal"
                            class="btn btn-success btn-sm rounded-0 px-3"  style="font-size:14px;">Update</button>
                        </td>
                        <td class="text-start">
                            <form action="{{route('image.delete',$image->id)}}" method="post">
                                @csrf 
                                @method('PUT')
                                <button type="submit"
                                class="btn btn-danger btn-sm rounded-0 px-3"  style="font-size:14px;">Destory</button>
                            </form>
                        </td>
                    </tr>
                    <div class="modal fade" id="editModal{{$image->id}}" aria-hidden="true" aria-labelledby="editModal{{$image->id}}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg ">
                            <div class="modal-content bg-secondary text-white rounded-0">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" >Modal 2</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{route('admin.update', $image->id)}}" method="post"  enctype="multipart/form-data">
                            @csrf 
                            @method('put')
                              <div class="form-group mb-3 ">
                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Description <span class="text-danger">*</span></label>
                                    <input type="text" value="{{ $image->description }}" name="name" placeholder="Enter the postion" class="form-control rounded-0 form-input text-muted"  style="padding:10px 15px;font-size:13px; ">
                                </div>
                                <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">File <span class="text-danger">*</span></label>
                                        <input type="file" name="image" class="form-control rounded-0 form-input text-muted" style="padding:10px 15px;font-size:13px; ">
                                </div>
                                 <div class="form-group mb-3 ">
                                        <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Mobial Image <span class="text-danger">*</span></label>
                                        <input type="file" name="mob_img" class="form-control rounded-0 form-input text-muted" style="padding:10px 15px;font-size:13px; ">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-outline-light rounded-0 px-5" style="font-size:14px;">Update Data</button>
                                </form>
                            </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
