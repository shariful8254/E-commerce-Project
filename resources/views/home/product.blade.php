
@if  (session('success'))
    <div style="background-color: green;color:white; margin-bottom: 12px; ">
        {{  (session('success'))}}
    </div>

@endif


<section class="shop_section layout_padding">
    <div class="container">
        <div class="heading_container heading_center">




            <h2>
             all products
            </h2>
        </div>
        <div class="row">


            @foreach ($product as $products)



                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="box">
                        <a href="">
                            <div class="img-box">
                            <img src="/products/{{ $products->image}}" >
                            </div>
                            <div class="detail-box">
                                <h6>
                                   {{ $products->title }}
                                </h6>
                                <h6>
                                    Price
                                    <span>
                                       ${{ $products->price }}
                                    </span>
                                </h6>
                            </div>

                       <div style="padding: 10px">
                        <a class="btn btn-success" href="{{ url('details_product', $products->id) }}">Details</a>



                        <a class="btn btn-danger" href="{{ url('add_cart', $products->id) }}">Add to Cart</a>
                    </div>



                        </a>
                    </div>
                </div>

            @endforeach

            </div>
        </div>
        <div class="btn-box">
            <a href="">
                View All Products
            </a>
        </div>
    </div>
</section>
