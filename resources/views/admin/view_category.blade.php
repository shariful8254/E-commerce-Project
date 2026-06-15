<!DOCTYPE html>
<html>

<head>
    @include('admin.css')

        <style type="text/css">
            .div_deg {
              display: flex;
              justify-content: center;
              align-items: center;
              padding:30px;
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
                <h2 style="color: white">Add Category</h2>

            @if  (session('success'))
                <div style="background-color: green;color:white; margin-bottom: 12px; ">
                    {{  (session('success'))}}
                </div>

            @endif






               <div class="div_deg">



              <form action="{{ url('/add_category') }}" method="POST">
                @csrf
               <div>
                <input type="text" name="category" placeholder="Category Name">
                <input class="btn btn-primary"  type="submit" value="Add Category">
              </div>


              </form>

              </div>

             <div>


                <table class="table table-bordered">
                    <thead>
                    <tr >
                        <th>Category Name</th>
                        <th>Action</th>
                    </tr>

                    </thead>
                    <tbody>

                        @foreach ($data as $data)
                    <tr>
                        <td>{{ $data->category_name }}</td>

                        <td>
                            <a class="btn btn-success" href="{{ url('/edit_category', $data->id) }}">Edit</a>
                        </td>
                        
                        <td><a onclick="return confirm('Are you sure to delete this?')"
                         class="btn btn-danger" href="{{ url('/delete_category', $data->id) }}">Delete</a></td>
                    </tr>

                    @endforeach

                    </tbody>
                </table>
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

