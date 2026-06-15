<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    public function index()
    {
     $user =  User::where('user_type','user')->get()->count();

      $product      = Product::all()->count();

        $order     = Order::all()->count();

        $delivered      = Order::where('status','Delivered')->get()->count();

        return view('admin.index',compact('user','product','order','delivered'));
    }

    public function home()
    {
      $product  = Product::all();


      if(Auth::id()){
            $user   = Auth::user();

            $userid  = $user->id;

            $count   = Cart::where('user_id', $userid)->count();
      }
       else
        {

        $count = '';

       }







        return view('home.index',compact('product','count'));
    }


    public function login_home()
    {
        $product  = Product::all();

        if (Auth::id()) {
            $user   = Auth::user();

            $userid  = $user->id;

            $count   = Cart::where('user_id', $userid)->count();
        } else {

            $count = '';
        }


        return view('home.index', compact('product','count'));

    }

    public function detailsProduct($id){

        $data  =Product::findOrFail($id);

        if (Auth::id()) {
            $user   = Auth::user();

            $userid  = $user->id;

            $count   = Cart::where('user_id', $userid)->count();
        } else {

            $count = '';
        }


        return view('home.details_product',compact('data','count'));
    }

    public function addCart($id)
    {

    $product_id = $id;

    $user = Auth::user();

    $user_id = $user->id;

    $data = new Cart;

    $data->user_id = $user_id;

    $data->product_id = $product_id;


    $data->save();

    return redirect()->back()->with('success', 'Product Added to the cart Successfully');

    }


  public function myCart(){


        if (Auth::id()) {
            $user   = Auth::user();

            $userid  = $user->id;

            $count   = Cart::where('user_id', $userid)->count();

            $cart = Cart::where('user_id', $userid)->get();

        } else {

            $count = '';
        }



     return view('home.my_cart',compact('count','cart'))->with('success', 'Cash on Delivery Successfully');
  }

 public function deleteCart($id){
        $data = Cart::findOrFail($id);
        $data->delete();

        return redirect()->back()->with('success', 'Cart Product deleted successfully!');
 }

    public function comfirmOrder(Request $request) {


        $name = $request->name;

        $address = $request->address;

        $phone = $request->phone;

      $userid =  Auth::user()->id;
      $cart = Cart::where('user_id',$userid)->get();


        foreach($cart as $carts){

            $order =new Order;

           $order->name = $name;

            $order->address = $address;

            $order->phone = $phone;


            $order->user_id = $userid;
            $order->product_id = $carts->product_id;
            $order->save();




  }


     $cart_remove   = Cart::where('user_id',$userid)->get();

     foreach($cart_remove as $remove){
      $data = Cart::findOrFail($remove->id);
      $data->delete();
     }

        return redirect()->back();

    }

  public function myOrder(){


  $user=Auth::user()->id;

  $count = Cart::where('user_id',$user)->get()->count();

  $order = Order::where('user_id', $user)->get();


  return view('home.my_order',compact('count','order'));
  }


    public function shop()
    {
        $product  = Product::all();


        if (Auth::id()) {
            $user   = Auth::user();

            $userid  = $user->id;

            $count   = Cart::where('user_id', $userid)->count();
        } else {

            $count = '';
        }







        return view('home.shop', compact('product', 'count'));
    }

    public function why()
    {



        if (Auth::id()) {
            $user   = Auth::user();

            $userid  = $user->id;

            $count   = Cart::where('user_id', $userid)->count();
        } else {

            $count = '';
        }







        return view('home.why', compact( 'count'));
    }



}
