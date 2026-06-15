<!DOCTYPE html>
<html>

<head>
    @include('home.css')

<style>

.detail-box{
    padding: 16px;
}

</style>


</head>

<body>
    <div class="hero_area">
        <!-- header section strats -->
        @include('home.header')
        <!-- end header section -->

    </div>


@if  (session('success'))
    <div style="background-color: blue;color:white; margin-bottom: 12px; ">
        {{  (session('success'))}}
    </div>

@endif


    <!--product details start-->

    <section class="shop_section layout_padding">
        <div class="container">
            <div class="heading_container heading_center">
                <h2>
                  All Products
                </h2>
            </div>
            <div class="row">






                    <div class="col-md-12 ">
                        <div class="box">
                            <a href="">
                                <div class="img-box">
                                    <img width="250"   src="/products/{{ $data->image}}">
                                </div>
                                <div class="detail-box">
                                    <h6>
                                        {{ $data->title }}
                                    </h6>
                                    <h6>
                                        Price
                                        <span>
                                            ${{ $data->price }}
                                        </span>
                                    </h6>
                                </div>

                    <div class="detail-box">
                        <h6>Category :
                            {{ $data->category }}
                        </h6>
                        <h6>
                            Available  Quantity
                            <span>
                                ${{ $data->quantity }}
                            </span>
                        </h6>
                    </div>


                    <div class="detail-box">
                          <h6>
                            Description :
                            <span>
                                {{ $data->description}}
                            </span>
                            </h6>



                    </div>


                <div class="detail-box">
                    <a class="btn btn-primary" href="{{ url('add_cart', $data->id) }}">Add to Cart</a>
                </div>





                        </div>
                    </div>




    </section>


    <!--product details end-->











    <!-- info section -->

    @include('home.footer')

    <!-- end info section -->


    <script src="{{ asset('js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
    </script>
    <script src="{{ asset('js/custom.js') }}"></script>

</body>

</html>
