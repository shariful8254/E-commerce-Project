<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Pagination\Paginator;
use Barryvdh\DomPDF\Facade\Pdf;
class AdminController extends Controller
{
    public function viewCategory()
    {
        $data = Category::all();
        return view('admin.view_category', compact('data'));
    }

  public function addCategory(Request $request)
    {
       $category = new Category();
       $category->category_name = $request->category;

      $category->save();


 return redirect()->back()->with('success', 'Category added successfully!');
   }

    public function deleteCategory($id)
    {
         $data = Category::findOrFail($id);
        $data->delete();
        return redirect()->back()->with('success', 'Category deleted successfully!');

    }


    public function editCategory($id)
    {
        $data = Category::findOrFail($id);
        return view('admin.edit_category', compact('data'));
    }

    public function updateCategory(Request $request, $id)
    {
        $data = Category::findOrFail($id);
        $data->category_name = $request->category;
        $data->save();
        return redirect('view_category')->with('success', 'Category updated successfully!');
    }


   public function addProduct(Request $request)
   {

      $category = Category::all();

      return view('admin.add_product', compact('category'));
   }

 public function uploadProduct(Request $request)
 {
    // Validate the incoming request data
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5048',
        'price' => 'required|numeric',
        'category' => 'required|string|max:255',
        'quantity' => 'required|integer',
    ]);

    // Create a new product instance
    $data = new Product();
    $data->title = $request->input('title');
    $data->description = $request->input('description');
    $data->price = $request->input('price');
    $data->category = $request->input('category');
    $data->quantity = $request->input('quantity');

   $image = $request->file('image');
    if ($image) {
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $request->image->move('products', $imageName);
        $data->image = $imageName;
    }

    // Save the product to the database
    $data->save();

    return redirect()->back()->with('success', 'Product added successfully!');
 }

public function viewProduct()
{
        $product = Product::paginate(4);// Adjust the number of items per page as needed
    return view('admin.view_product', compact('product'));

}


public function deleteProduct($id)
{
    $data = Product::findOrFail($id);
    $imagePath = public_path('products/' . $data->image);
    if (file_exists($imagePath)) {
        unlink($imagePath); // Delete the image file from the server
    }

    $data->delete();
    return redirect()->back()->with('success', 'Product deleted successfully!');


}


public function editProduct($id)
{
    $data = Product::findOrFail($id);
    $category = Category::all();
    return view('admin.edit_product', compact('data', 'category'));

}

public function updateProduct(Request $request, $id)
{
    // Validate the incoming request data
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5048',
        'price' => 'required|numeric',
        'category' => 'required|string|max:255',
        'quantity' => 'required|integer',
    ]);

    // Find the existing product
    $data = Product::findOrFail($id);
    $data->title = $request->input('title');
    $data->description = $request->input('description');
    $data->price = $request->input('price');
    $data->category = $request->input('category');
    $data->quantity = $request->input('quantity');

   $image = $request->file('image');
    if ($image) {
        // Delete the old image if it exists
        if ($data->image) {
            $oldImagePath = public_path('products/' . $data->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        // Upload the new image
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $request->image->move('products', $imageName);
        $data->image = $imageName;
    }

    // Save the updated product to the database
    $data->save();

    return redirect('view_product')->with('success', 'Product updated successfully!');


}




public function searchProduct(Request $request)
{
    $searchTerm = $request->input('search');
    $product = Product::where('title', 'LIKE', '%' . $searchTerm . '%')->
    orWhere('description', 'LIKE', '%' . $searchTerm . '%')->
    orWhere('price', 'LIKE', '%' . $searchTerm . '%')
    ->paginate(4);
    return view('admin.view_product', compact('product'));

}

 public function viewOrder(){

  $data   = Order::all();

  return view('admin.order',compact('data'));
 }

 public function onTheWay($id){

  $data = Order::findOrFail($id);
  $data->status = 'On the way';
  $data->save();

  return  redirect('/view_order');
 }

    public function Delivered($id)
    {

        $data = Order::findOrFail($id);
        $data->status = 'Delivered';
        $data->save();

        return  redirect('/view_order');
    }

    public function printPdf($id)
    {
    $data =  Order::findOrFail($id);


    $pdf=Pdf::loadView('admin.invoice',compact('data'));

    return $pdf->download('invoice.pdf');

    }
}
