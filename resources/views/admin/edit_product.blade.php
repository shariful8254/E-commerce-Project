<!DOCTYPE html>
<html>

<head>
    @include('admin.css')

<style type="text/css">
    .div_deg {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 60px;
    }

    label {
        display: inline-block;
        width: 200px;
        font-size: 18px !important;

        color: white !important;


    }
</style>



</head>

<body>

    @include('admin.header')


    @include('admin.sidebar')


    <!-- Sidebar Navigation end-->
    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

            <h2 style="color: white">Update Product</h2>

            @if  (session('success'))
                <div style="background-color: green;color:white; margin-bottom: 12px; ">
                    {{  (session('success'))}}
                </div>

            @endif

            <div class="div_deg">

                <form action="{{ url('/update_product', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label>Product Title</label>
                        <input type="text" name="title" value="{{ $data->title }}" required>
                    </div>

                    <div>
                        <label>Description</label>
                        <textarea name="description" required>{{ $data->description }}</textarea>
                    </div>



                    <div>
                        <label>Price</label>
                        <input type="text" name="price" value="{{ $data->price }}" required>
                    </div>

                   <div>
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="{{ $data->quantity }}" required>
                    </div>



                    <div>
                        <label>Product Category</label>

                        <select name="category" required>
                            <option value="{{ $data->category }}">{{ $data->category }}</option>



                        </select>
                    </div>

                 <div>


                    <label>Current Image</label>

                    <img src="/products/{{ $data->image }}" alt="" width="100">
                 </div>

                    <div>
                <label>New Image</label>

                <input type="file" name="image">
                </div>



                    <div>
                        <input type="submit" value="Update Product" class="btn btn-success">
                    </div>
            </div>



            </form>



            </div>




            </div>
        </div>
    </div>
    <!-- JavaScript files-->
    <script src="{{ asset('admincss/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/popper.js/umd/popper.min.js') }}"> </script>
    <script src="{{ asset('admincss/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/jquery.cookie/jquery.cookie.js') }}"> </script>
    <script src="{{ asset('admincss/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('admincss/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('admincss/js/charts-home.js') }}"></script>
    <script src="{{ asset('admincss/js/front.js') }}"></script>
</body>

</html>

