<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwag Center</title>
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
        
        .cust-placeholder::placeholder{
            color: #f8f9fa !important;
            opacity: 1;
        }
       

    </style>
</head>
<body class="w-100 bg-black text-white">

        <div class="w-100 bg-dark d-md-none d-block">
            <div class="d-flex justify-content-between align-items-center px-4">
            <a href="#"><img src=""  alt="suriname pass" width="130"></a>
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
                <img src="" alt="suriname pass" width="130">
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
            <a href="#"  class="rounded-3" style="color:white;background-color:black;"> Product </a>
            <a href="{{route('category.index')}}"> Category</a>
            <a href="{{route('admin.images')}}"> Images</a>
            <a href="{{route('headings')}}"> Text</a>

            <a href="#">Partners </a>

        </nav>
        
        <!-- Main Content -->
             
                <main class="col-md-10 content-area">
            <div class="d-flex justify-content-between align-items-center my-3 ">
                <h2>Product</h2>
                <a href="{{ route('product.create')}}"
                 class="btn btn-secondary text-white rounded-0" style="font-size:14px;font-weight:500">Add Product</a>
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
                @if ($errors->any())
                    <div>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li style="font-size:13px">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-dark table-striped align-middle">
                        <thead>
                            <tr>
                                <th>IMG</th>
                                <th>Product</th>
                                <th>Vendor</th>
                                <th>Price</th>
                                <th>Discount</th>
                                <th colspan=2 class="text-center">Update & Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($product as $str)
                            <tr>
                                <td>
                                    <img src="{{ asset( $str->images->value('img_path') ) }}" width="60">
                                </td>
                                <td>{{ $str->product_name }}</td>
                                <td>{{ $str->vendor }}</td>
                                <td>{{ $str->price }}</td>
                                <td>{{ $str->discount_price }}</td>

                                <!-- Edit Button -->
                                <td>
                                    <button 
                                    type="button"
                                    data-bs-target="#damo{{$str->id}}"
                                    data-bs-toggle="modal"
                                    class="btn btn-secondary rounded-0 btn-sm">
                                        Edit
                                    </button>
                                </td>

                                <!-- Delete Button -->
                                <td>
                                    <form action="{{ route('product.delete', $str->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you can delete the Product?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            
                            <div class="modal modal-xl fade" id="damo{{$str->id}}" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-secondary  rounded-0 text-white">
                                <div class="modal-header">
                                    <h1 class="modal-title " id="exampleModalToggleLabel" style="font-size:16px;">Edit</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{route('product.update',$str->id)}}" method="post" enctype="multipart/form-data">
                                        @csrf 
                                        @method('PUT')
                                        <div class="row">
                                        <div class="col-md-6 form-group mb-1 ">
                                                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Product <span class="text-danger">*</span></label>
                                                <input type="text" value="{{old('product_name', $str->product_name)}}" name="product_name" placeholder="Enter the product name"
                                                class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
                                            </div>
                                        
                                            <div class="col-md-6 form-group mb-1 ">
                                                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Vendor Name <span class="text-danger">*</span></label>
                                                <input type="text" value="{{old('vendor',$str->vendor)}}" name="vendor" placeholder="Enter the Vendor" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
                                            </div>

                                            <div class="col-md-12 form-group mb-1 ">
                                                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Text <span class="text-danger">*</span></label>
                                                <textarea name="text" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light" rows="1" placeholder="Description" style="padding:10px 15px;font-size:13px;">{{old('text',$str->text)}}</textarea>
                                            </div>
                                            <div class="col-md-4 form-group mb-1 ">
                                                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">category <span class="text-danger">*</span></label>
                                                <select name="category" id="" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px;">
                                                <option value="" selected>Select the category</option>
                                                @foreach($category as $cat)    
                                                <option value="{{$cat->id}}" {{ old('category', $str->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->text }}</option>
                                                @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4 form-group mb-1 ">
                                                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Price <span class="text-danger">*</span></label>
                                                <input type="number" value="{{old('price',$str->price)}}" name="price" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">

                                            </div>
                                            <div class="col-md-4 form-group mb-1 ">
                                                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Discount Price<span class="text-danger">*</span></label>
                                                <input type="number" value="{{old('discount_price',$str->discount_price)}}" name="discount_price" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
                                            </div>
                                                    <div id="variants">
                                                        @foreach($str->variants as $variant)
                                                        <div class="row {{$loop->first ? '' : 'variant-item'}}">
                                                        <div class="col-md-5 form-group mb-1 ">
                                                            <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Color</label>
                                                            <input type="text" value="{{old('color.'.$loop->index,$variant->color)}}" name="color[]" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
                                                        </div>
                                                        <div class="col-md-3 form-group mb-1 ">
                                                            <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Size<span class="text-danger">*</span></label>
                                                            <input type="text"  value="{{old('size.'.$loop->index,$variant->size)}}" name="size[]" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
                                                        </div>
                                                            <div class="col-10 col-md-3 form-group mb-1 ">
                                                                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Quantity <span class="text-danger">*</span></label>
                                                                <input type="number"  value="{{old('quantity.'.$loop->index,$variant->stock)}}" name="quantity[]" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
                                                        </div>
                                                        <div class="col-2 col-md-1 d-flex align-items-end mb-1">
                                                            <label for="" class="text-hidden"></label>
                                                            <input type="hidden">
                                                            <button type="button" class="btn btn-danger rounded-0 remove-variant mt-2">-</button>
                                                        </div>
                                                        </div>
                                                        <input type="hidden" name="variant_id[]" value="{{ $variant->id }}">
                                                        @endforeach


                                                    </div>

                                            <div class="col-md-12 form-group mb-1 ">
                                                    <label for="" class="form-label" style="font-size: 13px;font-weight: small;">File <span class="text-danger">*</span></label>
                                                    <input type="file" name="images[]" multiple class="form-control rounded-0 form-input bg-dark cust-placeholder text-light" style="padding:10px 15px;font-size:13px; ">
                                            </div>
                                            @foreach($str->images ?? [] as $img)
                                                <div class="d-inline-block position-relative">
                                                    <img src="{{ asset($img->img_path) }}" width="60">
                                                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}"> Delete
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="d-flex justify-content-end gap-3">
                                        <button type="submit" class="btn btn-outline-light rounded-0 px-5" style="font-size:14px;">Form Submit</button> 
                                        <button type="button" id="addVariant" class="btn btn-light rounded-0 px-5"  style="font-size:14px;">+ Add Size</button>
                                        </div>

                                    </form>                    

                                </div>
                                </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

        </main>

    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    // Add new variant row
    $('#addVariant').click(function(){
        let newRow = `  <div class="row variant-item">
        <div class="col-md-5 form-group mb-1 ">
            <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Color</label>
            <input type="text"name="color[]" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
        </div>
        <div class="col-md-3 form-group mb-1 ">
            <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Size<span class="text-danger">*</span></label>
            <input type="text" name="size[]" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
        </div>
            <div class="col-10 col-md-3 form-group mb-1 ">
                <label for="" class="form-label" style="font-size: 13px;font-weight: small;">Quantity <span class="text-danger">*</span></label>
                <input type="number" name="quantity[]" class="form-control rounded-0 form-input bg-dark cust-placeholder text-light"  style="padding:10px 15px;font-size:13px; ">
        </div>
            <div class="col-2 col-md-1 d-flex align-items-end mb-1">
            <label for="" class="text-hidden"></label>
            <button type="button" class="btn btn-danger rounded-0 remove-variant mt-3">-</button>
        </div>
        </div>`;

        $('#variants').append(newRow);
    });

    // Remove variant row
    $(document).on('click', '.remove-variant', function(){
        $(this).closest('.variant-item').remove();
    });

});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
