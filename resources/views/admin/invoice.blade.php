


<!doctype html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

<center>
    <h4>Customer name:{{ $data->name }}</h4>
    <h4>Customer address:{{ $data->address }}</h4>
    <h4>Phone:{{ $data->phone}}</h4>
    <h2>Product title:{{ $data->product->title }}</h2>
    <h2>Price:{{ $data->product->price}}</h2>

        <img height="250" width="300" src="products/{{$data->product->image }}">


</center>

</body>

</html>
