<!DOCTYPE html>
<html>

<head>
    @include('admin.css')

    <style type="text/css">
        .div_deg {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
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

            <h2 style="color:white">update Category</h2>

            @if  (session('success'))
                <div style="background-color: green;color:white; margin-bottom: 12px; ">
                    {{  (session('success'))}}
                </div>

            @endif

               <div class="div_deg">


                 <form action="{{ url('/update_category', $data->id) }}" method="POST">
                    @csrf

                    <input type="text" name="category" value="{{ $data->category_name }}" >
                    <input class="btn btn-primary"  type="submit" value="Update Category">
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

