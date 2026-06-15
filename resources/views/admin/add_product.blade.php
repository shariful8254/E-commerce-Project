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
       font-size: 18px!important;

       color: white!important;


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

                <h2 style="color: white">Add Product</h2>

                @if  (session('success'))
                    <div style="background-color: green;color:white; margin-bottom: 12px; ">
                        {{  (session('success'))}}
                    </div>

                @endif

              <div class="div_deg">

                <form action="{{ url('/upload_product') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                 <div>
                    <label>Product Title</label>
                    <input type="text"  name="title" required>
                  </div>

                  <div>
                    <label>Description</label>
                    <textarea name="description" required></textarea>
                  </div>

                  <div>
                    <label for="image">Product Image</label>
                    <input type="file" id="image" name="image">
                  </div>

                  <div>
                    <label>Price</label>
                    <input type="text"  name="price" required>
                  </div>

                  <div>
                    <label>Product Category</label>

                     <select name="category" required>
                      <option >Select a Option</option>

                          @foreach ($category as $category)
                            <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                            @endforeach

                     </select>
                  </div>

                  <div>
                    <label>Quantity</label>
                    <input type="number"  name="quantity" required>
                  </div>

                  <div>
                   <input type="submit" value="Add Product" class="btn btn-success">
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

