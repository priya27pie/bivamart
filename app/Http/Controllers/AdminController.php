<?php

namespace App\Http\Controllers;
//use Auth;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Product_image;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Subcategory;
use App\Models\Otherproduct;
use App\Models\Otherspecification;
use App\Models\Language;
use App\Models\Banner;
use App\Models\Homepage;
use App\Models\Series;
use App\Models\Brand;
use App\Models\Shipping;
use App\Models\Cod;
use App\Models\SpecialCod;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Courier;
use App\Models\OneRupeeProduct;
use App\Models\BivaPointTransaction;
use App\Models\Useraddress;
use App\Models\Profile;
use App\Models\StockNotification;
use App\Models\Wishlist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
  
public function index(){

    return view('admin.index');
}

public function login(Request $request){

   
  $validated = $request->validate([
            'email' => 'required|email',
            'password'=>'required|min:6',
          
        ]);

    if(Auth::attempt($validated)){
    $request->session()->regenerate();

if (Auth::user()->role !== 'Admin') {
        Auth::logout();
        return back()->with('error', 'Access denied');
    }

    return redirect('/admin/dashboard');
        }
    return back()->with('error', 'Wrong Credentials');
       
}
public function logout(Request $request){

    Auth::logout(); // Log out the current user

        $request->session()->invalidate(); // Invalidate the session

        $request->session()->regenerateToken(); // Regenerate the CSRF token

        return redirect('/admin'); 
}

public function forgotPassword(){

return view('admin.forget-password');

}
public function profile(){
      $profiles = Profile::findOrFail(1);
 // dd($profiles);
    return view('admin.profile',compact('profiles'));

}

public function editprofile(Request $request)
{
    $profile = Profile::findOrFail(1);

    $validated = $request->validate([
        'company_name'   => 'required',
        'title'          => 'nullable',
        'gst'            => 'nullable',
        'website'        => 'nullable',
        'city'           => 'nullable',
        'pincode'        => 'nullable',
        'address'        => 'nullable',
        'contact_person' => 'nullable',
        'email'          => 'nullable|email',
        'watsapp'        => 'nullable',
        'fb'             => 'nullable',
        'insta'          => 'nullable',
        'linkdin'        => 'nullable',
        'phone'          => 'nullable',
        'logo'           => 'nullable|image',
        'favicon'        => 'nullable|image',
        'state'         =>'nullable'
    ]);

    if ($request->hasFile('logo')) {
        $file = $request->file('logo');
        $imageName = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads'), $imageName);
        $validated['logo'] = $imageName;
    }

    if ($request->hasFile('favicon')) {
        $file = $request->file('favicon');
        $imageName = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads'), $imageName);
        $validated['favicon'] = $imageName;
    }

    $profile->update($validated);

    return redirect('/admin/profile')->with('success', 'Profile updated successfully!');
}
//Category

    public function dashboard(){
    return view('admin.dashboard');
    }
    public function addcategory(){
    $categories = Category::all();
    return view('admin.addcategory', ['categories' => $categories]);

    }  

public function addcategory_data(Request $request){
$category = new Category(); 
    
    $categorydata=$request->input('category');

 if (category::where('category', $categorydata)->exists()) {
            // A category with this name already exists
            return redirect()->back()->with([
                'error' => 'A category with this name already exists.'
            ])->withInput();
        }else{
   
    $category->category = $categorydata;
    $category->save();

        return redirect('/admin/addcategory')->with('status', 'Category created successfully!');
        } 



}
  public function deletecategory($id){
    $categories = Category::findOrFail($id);
            $categories->delete();
            return redirect()->back()->with('success', 'Product deleted successfully');


    }  
public function showcategory($id){
   $subcategory =Subcategory::findOrFail($id);
   $categories = Category::all();

return view('admin.showcategory',compact('subcategory','categories'));
 
}    
public function editcategory(Request $request,$id){

   $subcategory =Subcategory::findOrFail($id);
$validated = $request->validate([
              'name'=>'nullable',
              'category_id'=>'nullable',
              'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);
            
        // 🔥 Handle Image Upload
    if ($request->hasFile('image')) {

        // Delete old image (optional but recommended)
        if ($subcategory->picture && file_exists(public_path('uploads/'.$subcategory->image))) {
            unlink(public_path('uploads/'.$subcategory->image));
        }
                    $file = $request->file('image');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['image'] = $imageName;
                }    

               $subcategory->update($validated);
    return redirect('/admin/showcategory/'.$id)->with('success', 'category updated successfully!');
}    
    
 public function add_sub_category(){
    $categories = Category::all();

$subcategories = Subcategory::join('category', 'subcategories.category_id', '=', 'category.id')
    ->select('category.category as category', 'subcategories.name as subcategory','subcategories.id as id','subcategories.image as image')
    ->get();
return view('admin.add_sub_category', ['categories' => $categories,'subcategories' => $subcategories]);


    }  
public function addsubcategory_data(Request $request){
     $subcategory = new Subcategory(); 
    
     $categorydata=$request->input('category');
     $categoryid=$request->input('category_id');
  
 if (subcategory::where('name', $categorydata)->exists()) {
            // A category with this name already exists
            return redirect()->back()->with([
                'error' => 'A category with this name already exists.'
            ])->withInput();
        }else{
   
    $subcategory->name = $categorydata;
    $subcategory->category_id = $categoryid;

                    $file = $request->file('image');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                     $subcategory->image  = $imageName;


    $subcategory->save();

        return redirect('/admin/add_sub_category')->with('status', 'Category created successfully!');
        } 



}
public function deletesubcategory($id){
    $subcategories = Subcategory::findOrFail($id);
            $subcategories->delete();
            return redirect()->back()->with('success', 'Sub category deleted successfully');


    }  
//product
public function addproduct(){
         $categories = Category::all();
         $authors = Author::all();
         $publishers = Publisher::all();
         $languages = Language::all();
         $series = Series::all();

    return view('admin.addproduct', ['categories' => $categories,'authors' => $authors,'publishers' => $publishers,'languages' => $languages,'series' => $series]);
        //return view('admin.addproduct');


}
public function getSubcategories($id)
{
    return Subcategory::where('category_id', $id)->get();
}

public function addproduct_data(Request $request){

//return('aaa');
 
 $validated = $request->validate([
              'category'=>'required',
              'title' => 'required',
              'author' => 'required',
              'series' => 'nullable',
              'language' => 'required',
              'publisher' => 'required',
              'no_of_pages' => 'required',
              'binding' => 'required',
              'edition' => 'required',
              'illustrations' => 'required',
              'isbn' => 'required',
              'description' => 'nullable',
              'specification' => 'nullable',
              'price' => 'required',
              'discounted_price' => 'required',
              'published_on' => 'required|date', 
              'subcategories' => 'nullable|array',
              'subcategories.*' => 'exists:subcategories,id',
                'age' => 'nullable|array',
                'age.*' => 'string',
              'tags'=>'nullable',
              'weight'=>'required',
              'special_tag'=>'nullable',
              'tagcolor'=>'nullable',
              'stock'=>'required',
              

        ]);
   
$lastProduct = Product::orderBy('id', 'desc')->first();

    if ($lastProduct && $lastProduct->product_id) {
        $lastNumber = (int) substr($lastProduct->product_id, 4);
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }

    // Generate ID like PROD001
    $productId = 'PROD' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    $validated['product_id'] = $productId;
    //return($validated);
    $price=$request->input('price');
    $price1=$request->input('discounted_price');
    $dis=$price-$price1;
    $total_dis=$dis/$price;
    $dis_per=$total_dis*100;
    $discount=round($dis_per);
   
    $validated['discount'] = $discount;


$min_age = null;
$max_age = null;

if (!empty($validated['age'])) {

    $allMins = [];
    $allMaxs = [];

    foreach ($validated['age'] as $ageRange) {

        if (str_contains($ageRange, '+')) {

            $allMins[] = (int) str_replace('+', '', $ageRange);

        } else {

            [$min, $max] = explode('-', $ageRange);

            $allMins[] = (int) $min;
            $allMaxs[] = (int) $max;
        }
    }

    $min_age = min($allMins);
    $max_age = !empty($allMaxs) ? max($allMaxs) : null;
}

$validated['min_age'] = $min_age;
$validated['max_age'] = $max_age;

/* Store selected age groups as comma separated values */
$validated['age'] = !empty($validated['age'])? implode(',', $validated['age']): null;

  //  Product::create($validated);
$product = Product::create($validated);

if ($request->has('subcategories')) {
    foreach ($request->subcategories as $subId) {
        DB::table('product_subcategory')->insert([
            'product_id' => $product->id,
            'subcategory_id' => $subId
        ]);
    }
}
        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
               
            $imageName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);

            Product_image::create([
                'product_id' => $productId,
                'images' => $imageName
            ]);

            
            }
        }
    return redirect()->back()->with('success', 'Product added successfully');

    // The data is valid, proceed with insertion

}
public function allproduct(){

 $products = Product::all();
   return view('admin.allproduct', ['products' => $products]);

}
  public function deleteproduct($id,$product_id){
  
    $products = Product::findOrFail($id);

    $product_images = Product_image::where('product_id', $product_id)->get();
    
    foreach ($product_images as $img) {
        // delete file from folder (if exists)
        if ($img->images && file_exists(public_path('uploads/'.$img->images))) {
            unlink(public_path('uploads/'.$img->images));
        }

        // delete record
        $img->delete();
    }

        
            $products->delete();
          return redirect()->back()->with('success', 'Product deleted successfully');


    } 
public function showproduct($id,$product_id){
            $categories = Category::all();
            $subcategories = Subcategory::all();
         //   $products = Product::findOrFail($id);
             $authors = Author::all();
             $publishers = Publisher::all();   
             $languages = Language::all();
             $series = Series::all();

        $product = Product::with(['categoryData','subcategories','authorData','publisherData'])->findOrFail($id);
      
        $product_images = Product_image::where('product_id', $product_id)->get();
          return view('admin.showproduct',compact('product','product_images','categories','subcategories','publishers','authors','languages','series'));

}
public function editproduct(Request $request,$id,$product_id){

            $products = Product::findOrFail($id);
            $product_images = Product_image::where('product_id', $product_id)->get();

          $validated = $request->validate([
              'category'=>'required',
              'title' => 'required',
              'author' => 'required',
              'series' => 'nullable',
              'language' => 'required',
              'publisher' => 'required',
              'no_of_pages' => 'required',
              'binding' => 'required',
              'edition' => 'required',
              'illustrations' => 'required',
              'isbn' => 'required',
              'description' => 'nullable',
              'specification' => 'nullable',
              'price' => 'required',
              'discounted_price' => 'required',
              'published_on' => 'required|date', 
                'subcategories' => 'nullable|array',
                'subcategories.*' => 'exists:subcategories,id',
                'age' => 'nullable|array',
                'age.*' => 'string',
                'tags'=>'nullable',
                'weight'=>'required',
              'special_tag'=>'nullable',
              'tagcolor'=>'nullable',
              'stock'=>'required'

        
        ]);
    $price=$request->input('price');
    $price1=$request->input('discounted_price');
    $dis=$price-$price1;
    $total_dis=$dis/$price;
    $dis_per=$total_dis*100;
    $discount=round($dis_per);
   
    $validated['discount'] = $discount;

$min_age = null;
$max_age = null;

if (!empty($validated['age'])) {

    $allMins = [];
    $allMaxs = [];

    foreach ($validated['age'] as $ageRange) {

        if (str_contains($ageRange, '+')) {

            $allMins[] = (int) str_replace('+', '', $ageRange);

        } else {

            [$min, $max] = explode('-', $ageRange);

            $allMins[] = (int) $min;
            $allMaxs[] = (int) $max;
        }
    }

    $min_age = min($allMins);
    $max_age = !empty($allMaxs) ? max($allMaxs) : null;

    // Store as comma-separated string
    $validated['age'] = implode(',', $validated['age']);

} else {

    $validated['age'] = null;
}

$validated['min_age'] = $min_age;
$validated['max_age'] = $max_age;

//old stock
$oldStock = $products->stock;

$products->update($validated);

//dd($oldStock, $products->stock);
//notify me mail send
if ($oldStock <= 0 && $products->stock > 0) {

    $notifications = StockNotification::with('user')
        ->where('product_id', $product_id)
        ->where('product_type', 'book')
        ->get();

    foreach ($notifications as $notification) {

     //Mails
   $user_mail = (object)[
        'email' => $notification->user->email,
        'name'  =>$notification->user->name
    ];

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Welcome to Bivamart</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">

<tr>
<td style="background:#843900;padding:25px;text-align:center;">
<h1 style="color:#ffffff;margin:0;">Bivamart</h1>
</td>
</tr>

<tr>
<td style="padding:40px;">

<h2 style="color:#333;">Welcome '.$user_mail->name.'! </h2>

<p style="font-size:16px;color:#555;line-height:28px;">
Thank you for shopping with <strong>Bivamart</strong>.
</p>
<p style="font-size:16px;color:#555;line-height:28px;">
<strong>'.$products->title.'</strong> is back in stock and available to order now.
</p>

<p style="font-size:16px;color:#555;line-height:28px;">
We are excited to have you as part of our community.
Browse thousands of books and products at great prices.
</p>

<hr style="border:none;border-top:1px solid #eee;">

<p style="color:#666;font-size:14px;">
If you have any questions, simply reply to this email.
Our support team is always happy to help.
</p>

<p style="margin-top:35px;color:#333;">
Regards,<br>
<strong>Bivamart Team</strong>
</p>

</td>
</tr>

<tr>
<td style="background:#f8f8f8;padding:20px;text-align:center;font-size:13px;color:#777;">
Â© '.date('Y').' Bivamart. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
';


   Mail::send([], [], function ($message) use ($user_mail, $html) {

    $message->to($user_mail->email)
            ->subject('Product Back In Stock Notification Sent')
            ->html($html);

});
// Notification email to admin
Mail::raw(
    "Back in stock.\n\n"
    ."Name: {$user_mail->name}\n"
    ."Email: {$user_mail->email}\n"
    ."Registered At: ".now(),
    function ($message) {
        $message->to('noreplybivamart@sroa.info')
                ->subject('Product Back In Stock Notification Sent');
    }
);

        // Remove notification after sending
        $notification->delete();
    }
}


// 🔥 Sync subcategories
if ($request->has('subcategories')) {
    $products->subcategories()->sync($request->subcategories);
} else {
    $products->subcategories()->detach(); // remove all if none selected
}
/*
    if ($request->hasFile('replace_images')) {
        foreach ($request->file('replace_images') as $imgId => $file) {

            $image = Product_image::find($imgId);

            if ($image) {

                if (file_exists(public_path('uploads/'.$image->images))) {
                    unlink(public_path('uploads/'.$image->images));
                }

                $imageName = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('uploads'), $imageName);

                $image->update(['images' => $imageName]);
            }
        }
    }
    */

    // =========================================
    // 1. REPLACE EXISTING PRODUCT IMAGES
    // =========================================

    if ($request->hasFile('replace_images')) {

        foreach ($request->file('replace_images') as $imgId => $file) {

            if ($file && $file->isValid()) {

                // Check image belongs to this product
                $image = Product_image::where('id', $imgId)
                    ->where('product_id', $product_id)
                    ->first();

                if ($image) {

                    $imageName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

                    $file->move(public_path('uploads'), $imageName);

                    // Delete old image after successful upload
                    $oldPath = public_path('uploads/'.$image->images);

                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }

                    $image->images = $imageName;
                    $image->save();
                }
            }
        }
    }


    // =========================================
    // 2. ADD NEW PRODUCT IMAGES
    // =========================================

    if ($request->hasFile('new_images')) {

        // Count existing images
        $existingCount = Product_image::where('product_id', $product_id)
            ->count();

        // Maximum 4 images
        $remainingSlots = max(0, 4 - $existingCount);

        // Get only the available number of images
        $newImages = array_slice(
            $request->file('new_images'),
            0,
            $remainingSlots
        );

        foreach ($newImages as $file) {

            if ($file && $file->isValid()) {

                $imageName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

                $file->move(public_path('uploads'), $imageName);

                // Insert new image into database
                $newImage = new Product_image();

                $newImage->product_id = $product_id;
                $newImage->images = $imageName;

                $newImage->save();
            }
        }
    }




    return redirect('/admin/showproduct/'.$id.'/'.$product_id)->with('success', 'Product updated successfully!');



}

public function updateTrending(Request $request)
{
    $product = Product::find($request->id);

    if ($product) {
        $product->trending = $request->trending;
        $product->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}
public function updateLatest(Request $request)
{
    $product = Product::find($request->id);

    if ($product) {
        $product->latest = $request->latest;
        $product->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}
//author
public function addauthor(){
       
         //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.addauthor');


}

public function addauthor_data(Request $request){

//return('aaa');
 
 $validated = $request->validate([
              'author'=>'required',
               'email'=>'nullable',
             'dob' => 'date|nullable', 
              'sex'=>'nullable',
              'description'=>'nullable',         
              'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);
   
  
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;

    Author::create($validated);


    return redirect()->back()->with('success', 'Product added successfully');

    // The data is valid, proceed with insertion

}
public function allauthor(){

 $authors = Author::all();
   return view('admin.allauthor', ['authors' => $authors]);

}
public function showauthor($id){
   $authors = Author::findOrFail($id);
return view('admin.showauthor',compact('authors'));
 
}
public function editauthor(Request $request,$id){

   $authors = Author::findOrFail($id);
$validated = $request->validate([
              'author'=>'required',
               'email'=>'nullable',
             'dob' => 'nullable|date', 
              'sex'=>'nullable',
              'description'=>'nullable',         
              'picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);
            
        // 🔥 Handle Image Upload
    if ($request->hasFile('picture')) {

        // Delete old image (optional but recommended)
        if ($authors->picture && file_exists(public_path('uploads/'.$authors->picture))) {
            unlink(public_path('uploads/'.$authors->picture));
        }
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;
                }    

               $authors->update($validated);
    return redirect('/admin/showauthor/'.$id)->with('success', 'Author updated successfully!');
}

  public function deleteauthor($id){
  
    $authors = Author::findOrFail($id);

    
        // delete file from folder (if exists)
        if ($authors->picture && file_exists(public_path('uploads/'.$authors->picture))) {
            unlink(public_path('uploads/'.$authors->picture));
        }
        
        $authors->delete();
        return redirect()->back()->with('success', 'Author deleted successfully');


    } 
//publisher----------------------

    public function addpublisher(){
       
         //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.addpublisher');


}
public function addpublisher_data(Request $request){

      $validated = $request->validate([
                'name'=>'required',
                'email'=>'nullable',
                'phone' => 'nullable', 
                'description'=>'nullable',         
                'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);
   
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;

    Publisher::create($validated);


    return redirect()->back()->with('success', 'Publisher added successfully');
}

public function allpublisher(){

 $publishers = Publisher::all();
   return view('admin.allpublisher', compact('publishers'));

}

public function showpublisher($id){

$publishers = Publisher::findOrFail($id);
return view('admin.showpublisher',compact('publishers'));

}

public function editpublisher(Request $request,$id){

     $publishers = Publisher::findOrFail($id);

$validated = $request->validate([
              'name'=>'required',
               'email'=>'nullable',
             'phone' => 'nullable', 
              'description'=>'nullable',         
              'picture' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);

   // 🔥 Handle Image Upload
    if ($request->hasFile('picture')) {

        // Delete old image (optional but recommended)
        if ($publishers->picture && file_exists(public_path('uploads/'.$publishers->picture))) {
            unlink(public_path('uploads/'.$publishers->picture));
        }
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;
                }        
                    $publishers->update($validated);
   
    return redirect('/admin/showpublisher/'.$id)->with('success', 'Publisher updated successfully!');
}
  public function deletepublisher($id){
  
    $publishers = Publisher::findOrFail($id);

    
        // delete file from folder (if exists)
        if ($publishers->picture && file_exists(public_path('uploads/'.$publishers->picture))) {
            unlink(public_path('uploads/'.$publishers->picture));
        }
        
        $publishers->delete();
        return redirect()->back()->with('success', 'publishers deleted successfully');


    } 
//other products-------------------------
    public function addproduct_other(){
         $categories = Category::all();
        $brand = Brand::all();

return view('admin.addproduct_other', compact('categories', 'brand'));

}
public function addotherproduct_data(Request $request){

//return('aaa');
 
$validated = $request->validate([
              'category'=>'required',
              'title' => 'required',
              'description' => 'required',
              'specification' => 'nullable',
              'price' => 'required',
              'discounted_price' => 'required',
              'sub_category'=>'nullable',
              'label_name' => 'nullable|array',
              'label_name.*' => 'nullable|string|max:255',
              'lable_value' => 'nullable|array',
              'lable_value.*' => 'nullable|string|max:255',
              'tags'=>'nullable',
              'subcategories' => 'nullable|array',
              'subcategories.*' => 'exists:subcategories,id',
              'weight'=>'required',
              'special_tag'=>'nullable',
              'tagcolor'=>'nullable',
              'brand'=>'required',
              'stock'=>'required'

        ]);
   
$lastProduct = Otherproduct::orderBy('id', 'desc')->first();

    if ($lastProduct && $lastProduct->product_id) {
        $lastNumber = (int) substr($lastProduct->product_id, 5);
        $newNumber = $lastNumber + 1;
    } else {
        $newNumber = 1;
    }

    // Generate ID like PROD001
    $productId = 'OPROD' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

    $validated['product_id'] = $productId;
    //return($validated);
    $price=$request->input('price');
    $price1=$request->input('discounted_price');
    $dis=$price-$price1;
    $total_dis=$dis/$price;
    $dis_per=$total_dis*100;
    $discount=round($dis_per);
   
    $validated['discount'] = $discount;

    $otherproduct=Otherproduct::create($validated);
if($request->has('subcategories')) {
    foreach ($request->subcategories as $subId) {
        DB::table('otherproduct_subcategory')->insert([
            'otherproduct_id' => $otherproduct->id,
            'subcategory_id' => $subId
        ]);
    }
}

        if ($request->hasFile('file')) {
            foreach ($request->file('file') as $file) {
               
            $imageName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);

            Product_image::create([
                'product_id' => $productId,
                'images' => $imageName
            ]);

            
            }
        }
$labels = $validated['label_name'] ?? [];
$values = $validated['lable_value'] ?? [];

    foreach ($labels as $index => $label) {

    if (empty($label)) continue;

    Otherspecification::create([
        'product_id' => $productId,
        'label_name' => $label,
        'lable_value' => $values[$index]
    ]);
}
    return redirect()->back()->with('success', 'Product added successfully');


}

public function allproduct_other(){

 $products = Otherproduct::all();
   return view('admin.allproduct_other', ['products' => $products]);

}
public function showproduct_other($id,$product_id){
            $categories = Category::all();
               $brand = Brand::all();
         $subcategories = Subcategory::all();
            $otherproducts= Otherproduct::with(['categoryData','subcategoryData','subcategories'])->findOrFail($id);
            $product_images = Product_image::where('product_id', $product_id)->get();
            $otherspecifications = Otherspecification::where('product_id', $product_id)->get();
          return view('admin.showproduct_other',compact('otherproducts','product_images','categories','subcategories','otherspecifications','brand'));

}

public function updateSpec(Request $request){

  $spec = Otherspecification::find($request->id);

    if (!$spec) {
        return response()->json(['success' => false]);
    }

    $spec->update([
        'label_name' => $request->label_name,
        'lable_value' => $request->label_value
    ]);

    return response()->json(['success' => true]);
}


  public function deleteSpec(Request $request){
  
        $other = Otherspecification::findOrFail($request->id);
      
      
if ($other) {
    $other->delete();
    return response()->json(['success' => true]);
}


    } 

public function editproduct_other(Request $request,$id,$product_id){

         
           $products = Otherproduct::findOrFail($id);
           $product_images = Product_image::where('product_id', $product_id)->get();

          $validated = $request->validate([
              'category'=>'required',
              'title' => 'required',
              'description' => 'required',
              'specification' => 'nullable',
              'price' => 'required',
              'discounted_price' => 'required',
              'sub_category'=>'nullable',
              'label_name' => 'nullable|array',
              'label_name.*' => 'nullable|string|max:255',
              'lable_value' => 'nullable|array',
              'lable_value.*' => 'nullable|string|max:255',
              'tags'=>'nullable',
              'weight'=>'required',
              'special_tag'=>'nullable',
              'tagcolor'=>'nullable',
              'brand'=>'nullable',
              'stock'=>'required'


        ]);
    $price=$request->input('price');
    $price1=$request->input('discounted_price');
    $dis=$price-$price1;
    $total_dis=$dis/$price;
    $dis_per=$total_dis*100;
    $discount=round($dis_per);
   
    $validated['discount'] = $discount;


//old stock
$oldStock = $products->stock;

//dd($oldStock, $products->stock);
//notify me mail send
if ($oldStock <= 0 && $products->stock > 0) {

    $notifications = StockNotification::with('user')
        ->where('product_id', $product_id)
        ->where('product_type', 'book')
        ->get();

    foreach ($notifications as $notification) {

     //Mails
   $user_mail = (object)[
        'email' => $notification->user->email,
        'name'  =>$notification->user->name
    ];

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Welcome to Bivamart</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">

<tr>
<td style="background:#843900;padding:25px;text-align:center;">
<h1 style="color:#ffffff;margin:0;">Bivamart</h1>
</td>
</tr>

<tr>
<td style="padding:40px;">

<h2 style="color:#333;">Welcome '.$user_mail->name.'! </h2>

<p style="font-size:16px;color:#555;line-height:28px;">
Thank you for shopping with <strong>Bivamart</strong>.
</p>
<p style="font-size:16px;color:#555;line-height:28px;">
<strong>'.$products->title.'</strong> is back in stock and available to order now.
</p>

<p style="font-size:16px;color:#555;line-height:28px;">
We are excited to have you as part of our community.
Browse thousands of books and products at great prices.
</p>

<hr style="border:none;border-top:1px solid #eee;">

<p style="color:#666;font-size:14px;">
If you have any questions, simply reply to this email.
Our support team is always happy to help.
</p>

<p style="margin-top:35px;color:#333;">
Regards,<br>
<strong>Bivamart Team</strong>
</p>

</td>
</tr>

<tr>
<td style="background:#f8f8f8;padding:20px;text-align:center;font-size:13px;color:#777;">
Â© '.date('Y').' Bivamart. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
';


   Mail::send([], [], function ($message) use ($user_mail, $html) {

    $message->to($user_mail->email)
            ->subject('Product Back In Stock Notification Sent')
            ->html($html);

});
// Notification email to admin
Mail::raw(
    "Back in stock.\n\n"
    ."Name: {$user_mail->name}\n"
    ."Email: {$user_mail->email}\n"
    ."Registered At: ".now(),
    function ($message) {
        $message->to('noreplybivamart@sroa.info')
                ->subject('Product Back In Stock Notification Sent');
    }
);

        // Remove notification after sending
        $notification->delete();
    }
}


try {
    $products->update($validated);
} catch (\Exception $e) {
    dd($e->getMessage());
}


if ($request->has('subcategories')) {
    $products->subcategories()->sync($request->subcategories);
} else {
    $products->subcategories()->detach(); // remove all if none selected
}

    // Image replace logic (your code is correct 👍)
    if ($request->hasFile('replace_images')) {
        foreach ($request->file('replace_images') as $imgId => $file) {

            $image = Product_image::find($imgId);

            if ($image) {

                if (file_exists(public_path('uploads/'.$image->images))) {
                    unlink(public_path('uploads/'.$image->images));
                }

                $imageName = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('uploads'), $imageName);

                $image->update(['images' => $imageName]);
            }
        }
    }
$labels = $validated['label_name'] ?? [];
$values = $validated['lable_value'] ?? [];

    foreach ($labels as $index => $label) {

    if (empty($label)) continue;

    Otherspecification::create([
        'product_id' => $product_id,
        'label_name' => $label,
        'lable_value' => $values[$index]
    ]);
}

    return redirect('/admin/showproduct_other/'.$id.'/'.$product_id)->with('success', 'Product updated successfully!');



}

  public function deleteproduct_other($id,$product_id){
  
    $products = Otherproduct::findOrFail($id);

    $product_images = Product_image::where('product_id', $product_id)->get();


    foreach ($product_images as $img) {
        // delete file from folder (if exists)
        if ($img->images && file_exists(public_path('uploads/'.$img->images))) {
            unlink(public_path('uploads/'.$img->images));
        }

        // delete record
        $img->delete();
    }

        
            $products->delete();
           Otherspecification::where('product_id', $product_id)->delete();
        return redirect()->back()->with('success', 'publishers deleted successfully');


    } 
//language-------------------------------
    public function addlanguage(){
  $languages = Language::all();
              
return view('admin.addlanguage',compact('languages'));
    }

    public function addlanguage_data(Request $request){
     $language = new Language(); 
    
    $validated = $request->validate([
              'language_name'=>'required',
              'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', 

        ]);

 if (language::where('language_name', $validated['language_name'])->exists()) {
            // A category with this name already exists
            return redirect()->back()->with([
                'error' => 'A language with this name already exists.'
            ])->withInput();
        }else{
   

                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;

      Language::create($validated);

        return redirect('/admin/addlanguage')->with('status', 'Language created successfully!');
        } 



}
  public function deletelanguage($id){
  
    $languages = Language::findOrFail($id);

    
        // delete file from folder (if exists)
        if ($languages->picture && file_exists(public_path('uploads/'.$languages->picture))) {
            unlink(public_path('uploads/'.$languages->picture));
        }
        
        $languages->delete();
        return redirect()->back()->with('success', 'languages deleted successfully');


    } 
//user---------------------------    
public function alluser(){

 $users = User::all();
   return view('admin.alluser', ['users' => $users]);

}
public function showuser($id){

 $users = User::findOrFail($id);
 $addresses = Useraddress::where('user_id',$users->id)->get(); 

   return view('admin.showuser',compact('users','addresses'));

}

//slider---------------------

  public function addslider(){
       
         //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.addslider');


}
public function addslider_data(Request $request){

//return('aaa');
 
 $validated = $request->validate([
              'link'=>'required',
               'place'=>'required',
              'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);
   
  
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;

    Banner::create($validated);


    return redirect()->back()->with('success', 'banner added successfully');

    // The data is valid, proceed with insertion

}

//banner---------------------------
public function allbanner(){

 $banners = Banner::all();

   return view('admin.allbanner', ['banners' => $banners]);

}
public function showbanner($id){
   $banners = Banner::findOrFail($id);
return view('admin.showbanner',compact('banners'));
 
}

public function editbanner(Request $request,$id){

     $banner = Banner::findOrFail($id);

 
 $validated = $request->validate([
              'link'=>'required',
               'place'=>'required',
              'picture' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);

   // 🔥 Handle Image Upload
    if ($request->hasFile('picture')) {
       // Delete old image (optional but recommended)
        if ($banner->picture && file_exists(public_path('uploads/'.$banner->picture))) {
            unlink(public_path('uploads/'.$banner->picture));
        }
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;
                }        
                    $banner->update($validated);
   
    return redirect('/admin/showbanner/'.$id)->with('success', 'Banner updated successfully!');
}
  public function deletebanner($id){
  
     $banner = Banner::findOrFail($id);

    
        // delete file from folder (if exists)
        if ($banner->picture && file_exists(public_path('uploads/'.$banner->picture))) {
            unlink(public_path('uploads/'.$banner->picture));
        }
        
        $banner->delete();
        return redirect()->back()->with('success', 'banner deleted successfully');


    } 


//homepage=====================
  public function homepage(){
        $subcategories = Subcategory::all();
        $subcategory_book=Subcategory::where('category_id','2')->get(); //book category id=2
        $subcategory_other = Subcategory::where('category_id', '!=', 2)->get();
       //  $CategoryOther = Category::where('category', '!=', 'Books')->get();
       
        $homepage = Homepage::first();
        //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.homepage', ['subcategories' => $subcategories,'homepage' => $homepage,'subcategory_book' => $subcategory_book,'subcategory_other' => $subcategory_other]);


}

public function homepage_edit(Request $request,$id){

//return('aaa');
       $homepage = Homepage::first();
        $subcategories = Subcategory::all();
       $validated = $request->validate([
            'first_slider'=>'required',
            'latest_title'=>'required',
            'latest_bigtitle'=>'required',          
            'video'=>'nullable|mimes:mp4,mov,avi,wmv',
            'latest_slider'=>'nullable',         
            'second_slider'=>'nullable',         
            'category_image1' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
            'image1_link'=>'nullable',         
            'category_image2' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image2_link'=>'nullable',  
            'category_image3' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image3_link'=>'nullable',          
             'category_image4' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image4_link'=>'nullable',          
            'category_image5' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image5_link'=>'nullable',          
            'category_video' => 'nullable|mimes:mp4,mov,avi,wmv',
             'third_slider'=>'nullable',          
             'fourth_slider'=>'nullable',          
             'fifth_slider'=>'nullable',          
             'homecategory1'=>'nullable',          
             'homecategory2'=>'nullable',          
             'homecategory3'=>'nullable',          
             'homecategory4'=>'nullable',          
             'homecategory5'=>'nullable',          
            'latest_type'=>'nullable',         

       ]);
   
      if ($request->hasFile('category_image1')) {


        // Delete old image (optional but recommended)
        if ($homepage->category_image1 && file_exists(public_path('uploads/'.$homepage->category_image1))) {
            unlink(public_path('uploads/'.$homepage->category_image1));
        }
            
                    $file = $request->file('category_image1');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image1'] = $imageName;
                }

       if ($request->hasFile('category_image2')) {
  // Delete old image (optional but recommended)
        if ($homepage->category_image2 && file_exists(public_path('uploads/'.$homepage->category_image2))) {
            unlink(public_path('uploads/'.$homepage->category_image2));
        }

                    $file = $request->file('category_image2');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image2'] = $imageName;
                }   

   if ($request->hasFile('category_image3')) {

  // Delete old image (optional but recommended)
        if ($homepage->category_image3 && file_exists(public_path('uploads/'.$homepage->category_image3))) {
            unlink(public_path('uploads/'.$homepage->category_image3));
        }
                    $file = $request->file('category_image3');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image3'] = $imageName;
                }   

if ($request->hasFile('category_image4')) {

  // Delete old image (optional but recommended)
        if ($homepage->category_image4 && file_exists(public_path('uploads/'.$homepage->category_image4))) {
            unlink(public_path('uploads/'.$homepage->category_image4));
        }
                    $file = $request->file('category_image4');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image4'] = $imageName;
                }   

   if ($request->hasFile('category_image5')) {
  // Delete old image (optional but recommended)
        if ($homepage->category_image5 && file_exists(public_path('uploads/'.$homepage->category_image5))) {
            unlink(public_path('uploads/'.$homepage->category_image5));
        }
                    $file = $request->file('category_image5');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image5'] = $imageName;
                }   

if ($request->hasFile('video')) {

 // Delete old image (optional but recommended)
        if ($homepage->video && file_exists(public_path('uploads/'.$homepage->video))) {
            unlink(public_path('uploads/'.$homepage->video));
        }


    $file = $request->file('video');

    $filename = time().'.'.$file->getClientOriginalExtension();

    $destinationPath = public_path('uploads');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }

    $file->move($destinationPath, $filename);

    $validated['video'] = $filename;
}

if ($request->hasFile('category_video')) {

 // Delete old image (optional but recommended)
        if ($homepage->category_video && file_exists(public_path('uploads/'.$homepage->category_video))) {
            unlink(public_path('uploads/'.$homepage->category_video));
        }


    $file = $request->file('category_video');

    $filename = time().'.'.$file->getClientOriginalExtension();

    $destinationPath = public_path('uploads');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }

    $file->move($destinationPath, $filename);

    $validated['category_video'] = $filename;
}

    $homepage->update($validated);


    return redirect()->back()->with('success', 'Homepage added successfully');

    // The data is valid, proceed with insertion

}
//bookpage--------------------------------------
public function bookpage(){
        $subcategories = Subcategory::all();
        $bookpage = Homepage::findOrFail(2);
        $subcategory_book=Subcategory::where('category_id','2')->get(); //book category id=2
        //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.bookpage', ['subcategories' => $subcategories,'bookpage' => $bookpage,'subcategory_book' => $subcategory_book]);


}
public function bookpage_edit(Request $request,$id){

//return('aaa');
       $homepage = Homepage::findOrFail($id);
        $subcategories = Subcategory::all();
       $validated = $request->validate([
            'first_slider'=>'required',
            'latest_title'=>'required',
            'latest_bigtitle'=>'required',          
            'video'=>'nullable|mimes:mp4,mov,avi,wmv',
            'latest_slider'=>'nullable',         
            'second_slider'=>'nullable',         
            'category_image1' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
            'image1_link'=>'nullable',         
            'category_image2' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image2_link'=>'nullable',  
            'category_image3' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image3_link'=>'nullable',          
             'category_image4' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image4_link'=>'nullable',          
            'category_image5' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
             'image5_link'=>'nullable',          
            'category_video' => 'nullable|mimes:mp4,mov,avi,wmv',
              'third_slider'=>'nullable',          
             'fourth_slider'=>'nullable',          
             'fifth_slider'=>'nullable',          
             'homecategory1'=>'nullable',          
             'homecategory2'=>'nullable',          
             'homecategory3'=>'nullable',          
             'homecategory4'=>'nullable',          
             'homecategory5'=>'nullable',          
            'latest_type'=>'nullable',         


       ]);
   
      if ($request->hasFile('category_image1')) {


        // Delete old image (optional but recommended)
        if ($homepage->category_image1 && file_exists(public_path('uploads/'.$homepage->category_image1))) {
            unlink(public_path('uploads/'.$homepage->category_image1));
        }
            
                    $file = $request->file('category_image1');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image1'] = $imageName;
                }

       if ($request->hasFile('category_image2')) {
  // Delete old image (optional but recommended)
        if ($homepage->category_image2 && file_exists(public_path('uploads/'.$homepage->category_image2))) {
            unlink(public_path('uploads/'.$homepage->category_image2));
        }

                    $file = $request->file('category_image2');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image2'] = $imageName;
                }   

   if ($request->hasFile('category_image3')) {

  // Delete old image (optional but recommended)
        if ($homepage->category_image3 && file_exists(public_path('uploads/'.$homepage->category_image3))) {
            unlink(public_path('uploads/'.$homepage->category_image3));
        }
                    $file = $request->file('category_image3');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image3'] = $imageName;
                }   

if ($request->hasFile('category_image4')) {

  // Delete old image (optional but recommended)
        if ($homepage->category_image4 && file_exists(public_path('uploads/'.$homepage->category_image4))) {
            unlink(public_path('uploads/'.$homepage->category_image4));
        }
                    $file = $request->file('category_image4');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image4'] = $imageName;
                }   

   if ($request->hasFile('category_image5')) {
  // Delete old image (optional but recommended)
        if ($homepage->category_image5 && file_exists(public_path('uploads/'.$homepage->category_image5))) {
            unlink(public_path('uploads/'.$homepage->category_image5));
        }
                    $file = $request->file('category_image5');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['category_image5'] = $imageName;
                }   

if ($request->hasFile('video')) {

 // Delete old image (optional but recommended)
        if ($homepage->video && file_exists(public_path('uploads/'.$homepage->video))) {
            unlink(public_path('uploads/'.$homepage->video));
        }


    $file = $request->file('video');

    $filename = time().'.'.$file->getClientOriginalExtension();

    $destinationPath = public_path('uploads');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }

    $file->move($destinationPath, $filename);

    $validated['video'] = $filename;
}

if ($request->hasFile('category_video')) {

 // Delete old image (optional but recommended)
        if ($homepage->category_video && file_exists(public_path('uploads/'.$homepage->category_video))) {
            unlink(public_path('uploads/'.$homepage->category_video));
        }


    $file = $request->file('category_video');

    $filename = time().'.'.$file->getClientOriginalExtension();

    $destinationPath = public_path('uploads');

    if (!file_exists($destinationPath)) {
        mkdir($destinationPath, 0777, true);
    }

    $file->move($destinationPath, $filename);

    $validated['category_video'] = $filename;
}

    $homepage->update($validated);


    return redirect()->back()->with('success', 'Homepage added successfully');

    // The data is valid, proceed with insertion

}
//series------------------------------
public function addseries(){
       
         //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.addseries');


}

public function addseries_data(Request $request){

//return('aaa');
 
 $validated = $request->validate([
              'name'=>'required',       
              'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
              'link'=>'required', 
         
        ]);
   
  if ($request->hasFile('picture')) {

                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;
                }
    Series::create($validated);


    return redirect()->back()->with('success', 'Series added successfully');

    // The data is valid, proceed with insertion

}

public function allseries(){

 $series = Series::all();

   return view('admin.allseries', ['series' => $series]);

}
public function showseries($id){
   $series = Series::findOrFail($id);
return view('admin.showseries',compact('series'));
 
}

public function editseries(Request $request,$id){

     $series = Series::findOrFail($id);

 
 $validated = $request->validate([
              'link'=>'required',
               'name'=>'required',
              'picture' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);

   // 🔥 Handle Image Upload
    if ($request->hasFile('picture')) {

        // Delete old image (optional but recommended)
        if ($series->picture && file_exists(public_path('uploads/'.$series->picture))) {
            unlink(public_path('uploads/'.$series->picture));
        }
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;
                }        
                    $series->update($validated);
   
    return redirect('/admin/showseries/'.$id)->with('success', 'Series updated successfully!');
}

  public function deleteseries($id){
  
     $series = Series::findOrFail($id);

    
        // delete file from folder (if exists)
        if ($series->picture && file_exists(public_path('uploads/'.$series->picture))) {
            unlink(public_path('uploads/'.$series->picture));
        }
        
        $series->delete();
        return redirect()->back()->with('success', 'series deleted successfully');


    } 

public function updateseriesStatus(Request $request)
{
    $series = Series::find($request->id);

    if ($series) {
        $series->show_in_frontend = $request->show_in_frontend;
        $series->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}


//brand------------------------
public function addbrand(){
       
         //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.addbrand');


}
public function addbrand_data(Request $request){

//return('aaa');
 
 $validated = $request->validate([
              'name'=>'required',
               'location'=>'nullable',
               'phone'=>'nullable',
              'picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);
   
  
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;

    Brand::create($validated);


    return redirect()->back()->with('success', 'Brand added successfully');

    // The data is valid, proceed with insertion

}
public function allbrand(){

 $brands = Brand::all();
   return view('admin.allbrand', ['brands' => $brands]);

}
public function showbrand($id){
   $brand = Brand::findOrFail($id);
return view('admin.showbrand',compact('brand'));
 
}

public function editbrand(Request $request,$id){

     $brand = Brand::findOrFail($id);

 
 $validated = $request->validate([
              'location'=>'nullable',
              'phone'=>'nullable',
               'name'=>'required',
              'picture' => 'image|mimes:jpg,jpeg,png,webp|max:2048', 
         
        ]);

   // 🔥 Handle Image Upload
    if ($request->hasFile('picture')) {

        // Delete old image (optional but recommended)
        if ($brand->picture && file_exists(public_path('uploads/'.$brand->picture))) {
            unlink(public_path('uploads/'.$brand->picture));
        }
                    $file = $request->file('picture');
                    $imageName = time().'_'.$file->getClientOriginalName();
                    $file->move(public_path('uploads'), $imageName);
                    $validated['picture'] = $imageName;
                }        
                    $brand->update($validated);
   
    return redirect('/admin/showbrand/'.$id)->with('success', 'brand updated successfully!');
}


  public function deletebrand($id){
  
     $brand = Brand::findOrFail($id);

    
        // delete file from folder (if exists)
        if ($brand->picture && file_exists(public_path('uploads/'.$brand->picture))) {
            unlink(public_path('uploads/'.$brand->picture));
        }
        
        $brand->delete();
        return redirect()->back()->with('success', 'brand deleted successfully');


    } 

public function updateBrandStatus(Request $request)
{
    $brand = Brand::find($request->id);

    if ($brand) {
        $brand->show_in_frontend = $request->show_in_frontend;
        $brand->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}
public function updateAuthorStatus(Request $request)
{
    $author = Author::find($request->id);

    if ($author) {
        $author->show_in_frontend = $request->show_in_frontend;
        $author->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}
public function updatePublisherStatus(Request $request)
{
    $publisher = Publisher::find($request->id);

    if ($publisher) {
        $publisher->show_in_frontend = $request->show_in_frontend;
        $publisher->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}
 //feedback--------------------   
public function addfeedback(){
       
         //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.addfeedback');


}

public function addfeedback_data(Request $request){

//return('aaa');
 
 $validated = $request->validate([
              'name'=>'required',
               'content'=>'required',
         
        ]);
   
   DB::table('feedbacks')->insert($validated);


    return redirect()->back()->with('success', 'Feedback added successfully');

    // The data is valid, proceed with insertion

}

public function editfeedback(Request $request,$id){

     $feedback = Feedback::findOrFail($id);

 
 $validated = $request->validate([
              'content'=>'required',
               'name'=>'required',
         
        ]);

   // 🔥 Handle Image Upload
        
                    $feedback->update($validated);
   
    return redirect('/admin/showbrand/'.$id)->with('success', 'brand updated successfully!');
}

public function allfeedback(){

 $feedbacks=  DB::table('feedbacks')->get();
   return view('admin.allfeedback', ['feedbacks' => $feedbacks]);

}
public function updateFeedbackStatus(Request $request)
{
    $product = Product::find($request->id);

    if ($product) {
        $product->trending = $request->trending;
        $product->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}
//shipping-----------------------------
public function shipping(){

  $shipping = Shipping::findOrFail(1);

    return view('admin.shipping',compact('shipping'));
}
public function shippingEdit(Request $request,$id){

//return('aaa');
       $shipping = Shipping::findOrFail($id);
      
       $validated = $request->validate([
            'citybase_next'=>'required',
            'citybase'=>'required',
            'statebase_next'=>'required',         
            'statebase'=>'required',         
            'statebase_next'=>'required',         
            'countrybase_next'=>'required',         
            'countrybase'=>'required',         
            'spclpincode_nxt'=>'required',         
            'spclpincode_base'=>'required',         

       ]);
   
    $shipping->update($validated);


    return redirect()->back()->with('success', 'Shipping added successfully');

    // The data is valid, proceed with insertion

}

 public function codPincode(){
 // $languages = Language::all();
 $cod = Cod::all();
             
return view('admin.codPincode',compact('cod'));
    }

 
 public function addcodPincode(Request $request)
{
    $request->validate([
        'pincode'     => 'nullable|digits:6',
        'pincode_xls' => 'nullable|mimes:csv,txt,xlsx,xls',
    ]);

    // At least one field is required
    if (!$request->filled('pincode') && !$request->hasFile('pincode_xls')) {
        return back()->with('error', 'Please enter a pincode or upload a file.');
    }

    // Insert single pincode
    if ($request->filled('pincode')) {

        DB::table('cod')->updateOrInsert(
            ['pincode' => $request->pincode],
            [
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    // Upload file
if ($request->hasFile('pincode_xls')) {

    $file = $request->file('pincode_xls');
    $extension = strtolower($file->getClientOriginalExtension());

    if ($extension == 'csv') {

        $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $pincode) {

            $pincode = trim($pincode);

            if (!empty($pincode)) {

                DB::table('cod')->insert([
                    'pincode' => $pincode,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

    } else {
        return back()->with('error', 'Currently only CSV files are supported.');
    }
}

    return back()->with('success', 'Pincode(s) added successfully.');
}


  public function deletecod($id){
  
    $scod = Cod::findOrFail($id);
        
        $scod->delete();
        return redirect()->back()->with('status', ' deleted successfully');


    } 
 public function specialPincode(){
 // $languages = Language::all();
 $special_cod = SpecialCod::all();
             
return view('admin.specialPincode',compact('special_cod'));
    }
public function addspclPincode(Request $request)
{

    $request->validate([
        'pincode'     => 'nullable|digits:6',
        'pincode_xls' => 'nullable|mimes:csv,txt,xlsx,xls',
    ]);

    // At least one field is required
    if (!$request->filled('pincode') && !$request->hasFile('pincode_xls')) {
        return back()->with('error', 'Please enter a pincode or upload a file.');
    }

    // Insert single pincode
    if ($request->filled('pincode')) {

        DB::table('special_cod')->updateOrInsert(
            ['pincode' => $request->pincode],
            [
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    // Upload file
if ($request->hasFile('pincode_xls')) {

    $file = $request->file('pincode_xls');
    $extension = strtolower($file->getClientOriginalExtension());

    if ($extension == 'csv') {

        $lines = file($file->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $pincode) {

            $pincode = trim($pincode);

            if (!empty($pincode)) {

                DB::table('special_cod')->insert([
                    'pincode' => $pincode,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

    } else {
        return back()->with('error', 'Currently only CSV files are supported.');
    }
}

    return back()->with('success', 'Pincode(s) added successfully.');

}

  public function deletespecialcod($id){
  
    $scod = SpecialCod::findOrFail($id);
        
        $scod->delete();
        return redirect()->back()->with('status', ' deleted successfully');


    } 
//Bill details
public function allbill(){
  $orders = Order::all();
             
return view('admin.allbill',compact('orders'));
    }
public function initiatedBill()
{
    $orders = Order::where('status', 'Initiated')->latest()->get();

    return view('admin.initiatedBill', compact('orders'));
}

public function authorizeBill(Request $request)
{
    $order = Order::findOrFail($request->order_id);

    $order->status = 'Pending';
    $order->transaction_id = $request->transaction_id; 
    $order->payment_method = 'Online'; 
    $order->pay_status = 'Paid'; 
    $order->save();

    return redirect()->back()->with('success', 'Bill authorized successfully.');
}
 public function deletebill($id){
  
    $order = Order::findOrFail($id);
        
        $order->delete();
        return redirect()->back()->with('status', ' deleted successfully');


    } 
public function pendingBill(Request $request)
{
    $orders = Order::where('status', 'Pending');

    if($request->filled('date1')){
        $orders->whereDate('created_at','>=',$request->date1);
    }

    if($request->filled('date2')){
        $orders->whereDate('created_at','<=',$request->date2);
    }
    $orders = $orders->latest()->get();
    return view('admin.pendingBill', compact('orders'));
}

public function confirmBill(Request $request)
{
    $order = Order::findOrFail($request->order_id);

    $order->status = 'Confirmed';
    $order->tentative_date = $request->tentative_date;
    $order->save();
$order_item = OrderItem::where('order_id', $order->id)->get();
foreach ($order_item as $item) {

        if (str_starts_with($item->product_id, 'PROD')) {

    $product = Product::where('product_id', $item->product_id)->first();
    $product->stock = $product->stock-$item->qty;
    $product->save();

        } elseif (str_starts_with($item->product_id, 'OPROD')) {

    $product = Otherproduct::where('product_id', $item->product_id)->first();
    $product->stock = $product->stock-$item->qty;
    $product->save();
        } else {
            $product = null;
        }

        // Attach complete product details to the item
        $item->product_details = $product;
    }
 $user_mail = (object)[
        'email' => $order->shipping_mail,
        'name'  =>$order->shipping_name,
        'order_id'=>$order->order_id
    ];

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Welcome to Bivamart</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">

<tr>
<td style="background:#843900;padding:25px;text-align:center;">
<h1 style="color:#ffffff;margin:0;">Bivamart</h1>
</td>
</tr>

<tr>
<td style="padding:40px;">

<h2 style="color:#333;">Welcome '.$user_mail->name.'!</h2>

<p style="font-size:16px;color:#555;line-height:28px;">
Thank you for shopping with <strong>Bivamart</strong>.
</p>
<p style="font-size:16px;color:#555;line-height:28px;">
Your order with order id: '.$user_mail->order_id.' is Confirmed. We will dispatch it soon.
</p>

<p style="font-size:16px;color:#555;line-height:28px;">
We are excited to have you as part of our community.
Browse thousands of books and products at great prices.
</p>

<hr style="border:none;border-top:1px solid #eee;">

<p style="color:#666;font-size:14px;">
If you have any questions, simply reply to this email.
Our support team is always happy to help.
</p>

<p style="margin-top:35px;color:#333;">
Regards,<br>
<strong>Bivamart Team</strong>
</p>

</td>
</tr>

<tr>
<td style="background:#f8f8f8;padding:20px;text-align:center;font-size:13px;color:#777;">
Â© '.date('Y').' Bivamart. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
';


   Mail::send([], [], function ($message) use ($user_mail, $html) {

    $message->to($user_mail->email)
            ->subject('Order Status Confirmed')
            ->html($html);

});
// Notification email to admin
Mail::raw(
    "Order Status Confirmed.\n\n"
    ."Name: {$user_mail->name}\n"
    ."Email: {$user_mail->email}\n"
    ."Registered At: ".now(),
    function ($message) {
        $message->to('noreplybivamart@sroa.info')
                ->subject('Order Status Confirmed');
    }
);

    return redirect()->back()->with('success', 'Order Confirmed successfully.');
}

public function billdetails($order_id){
 $order = Order::where('order_id', $order_id)->firstOrFail();
 $user = User::where('id', $order->user_id)->firstOrFail();

$order_item = OrderItem::where('order_id', $order->id)->get();
   foreach ($order_item as $item) {

        $image = Product_image::where('product_id', $item->product_id)
                             ->first();

        $item->image = $image ? $image->images : 'no-image.jpg';
    }
          
return view('admin.billdetails',compact('order','user','order_item'));
    }
public function billdetails_confirmed($order_id){
 $order = Order::where('order_id', $order_id)->firstOrFail();
 $user = User::where('id', $order->user_id)->firstOrFail();

$order_item = OrderItem::where('order_id', $order->id)->get();
   foreach ($order_item as $item) {

        $image = Product_image::where('product_id', $item->product_id)
                             ->first();

        $item->image = $image ? $image->images : 'no-image.jpg';
    }
          
return view('admin.billdetails_confirmed',compact('order','user','order_item'));
    }
    
 public function billdetails_initiated($order_id){
 $order = Order::where('order_id', $order_id)->firstOrFail();
 $user = User::where('id', $order->user_id)->firstOrFail();

$order_item = OrderItem::where('order_id', $order->id)->get();
   foreach ($order_item as $item) {

        $image = Product_image::where('product_id', $item->product_id)
                             ->first();

        $item->image = $image ? $image->images : 'no-image.jpg';
    }
          
return view('admin.billdetails_initiated',compact('order','user','order_item'));
    }   
 public function billdetails_packed($order_id){
 $order = Order::where('order_id', $order_id)->firstOrFail();
 $user = User::where('id', $order->user_id)->firstOrFail();

$order_item = OrderItem::where('order_id', $order->id)->get();
   foreach ($order_item as $item) {

        $image = Product_image::where('product_id', $item->product_id)
                             ->first();

        $item->image = $image ? $image->images : 'no-image.jpg';
    }
          
return view('admin.billdetails_packed',compact('order','user','order_item'));
    }     
  public function billdetails_shipped($order_id){
 $order = Order::where('order_id', $order_id)->firstOrFail();
 $user = User::where('id', $order->user_id)->firstOrFail();

$order_item = OrderItem::where('order_id', $order->id)->get();
   foreach ($order_item as $item) {

        $image = Product_image::where('product_id', $item->product_id)
                             ->first();

        $item->image = $image ? $image->images : 'no-image.jpg';
    }
          
return view('admin.billdetails_shipped',compact('order','user','order_item'));
    }     
   public function billdetails_delivered($order_id){
 $order = Order::where('order_id', $order_id)->firstOrFail();
 $user = User::where('id', $order->user_id)->firstOrFail();

$order_item = OrderItem::where('order_id', $order->id)->get();
   foreach ($order_item as $item) {

        $image = Product_image::where('product_id', $item->product_id)
                             ->first();

        $item->image = $image ? $image->images : 'no-image.jpg';
    }
          
return view('admin.billdetails_delivered',compact('order','user','order_item'));
    }        
    
public function confirmedBill(Request $request)
{
    $orders = Order::where('status', 'Confirmed');
     if($request->filled('date1')){
        $orders->whereDate('created_at','>=',$request->date1);
    }

    if($request->filled('date2')){
        $orders->whereDate('created_at','<=',$request->date2);
    }
    $orders = $orders->latest()->get();

    return view('admin.confirmedBill', compact('orders'));
} 

public function packBill(Request $request)
{
    $order = Order::findOrFail($request->order_id);

    $order->status = 'Packed';
    $order->packing_date = $request->packing_date;
    $order->save();
    
    $user_mail = (object)[
        'email' => $order->shipping_mail,
        'name'  =>$order->shipping_name,
        'order_id'=>$order->order_id
    ];

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Welcome to Bivamart</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">

<tr>
<td style="background:#843900;padding:25px;text-align:center;">
<h1 style="color:#ffffff;margin:0;">Bivamart</h1>
</td>
</tr>

<tr>
<td style="padding:40px;">

<h2 style="color:#333;">Welcome '.$user_mail->name.'!</h2>

<p style="font-size:16px;color:#555;line-height:28px;">
Thank you for shopping with <strong>Bivamart</strong>.
</p>
<p style="font-size:16px;color:#555;line-height:28px;">
Your order with order id: '.$user_mail->order_id.' is Packed. We will dispatch it soon.
</p>

<p style="font-size:16px;color:#555;line-height:28px;">
We are excited to have you as part of our community.
Browse thousands of books and products at great prices.
</p>

<hr style="border:none;border-top:1px solid #eee;">

<p style="color:#666;font-size:14px;">
If you have any questions, simply reply to this email.
Our support team is always happy to help.
</p>

<p style="margin-top:35px;color:#333;">
Regards,<br>
<strong>Bivamart Team</strong>
</p>

</td>
</tr>

<tr>
<td style="background:#f8f8f8;padding:20px;text-align:center;font-size:13px;color:#777;">
Â© '.date('Y').' Bivamart. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
';


   Mail::send([], [], function ($message) use ($user_mail, $html) {

    $message->to($user_mail->email)
            ->subject('Order Status Packed')
            ->html($html);

});
// Notification email to admin
Mail::raw(
    "Order Status Packed.\n\n"
    ."Name: {$user_mail->name}\n"
    ."Email: {$user_mail->email}\n"
    ."Registered At: ".now(),
    function ($message) {
        $message->to('noreplybivamart@sroa.info')
                ->subject('Order Status Packed');
    }
);


return redirect()->back()->with('success', 'Bill packed successfully.');
}
public function packedBill()
{
    $orders = Order::where('status', 'Packed')->get();
    $couriers = Courier::all();

    return view('admin.packedBill', compact('orders','couriers'));
} 
public function shipBill(Request $request)
{
    $order = Order::findOrFail($request->order_id);

    $order->status = 'Shipped';
    $order->courier = $request->courier;
    $order->awn_code = $request->awn_code;
    $order->tracking_url = $request->tracking_url;
    $order->shipping_date = $request->shipping_date;
    $order->save();

    $user_mail = (object)[
        'email' => $order->shipping_mail,
        'name'  =>$order->shipping_name,
        'order_id'=>$order->order_id,
        'tracking_url'=>$request->tracking_url
    ];

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Welcome to Bivamart</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">

<tr>
<td style="background:#843900;padding:25px;text-align:center;">
<h1 style="color:#ffffff;margin:0;">Bivamart</h1>
</td>
</tr>

<tr>
<td style="padding:40px;">

<h2 style="color:#333;">Welcome '.$user_mail->name.'!</h2>

<p style="font-size:16px;color:#555;line-height:28px;">
Thank you for shopping with <strong>Bivamart</strong>.
</p>
<p style="font-size:16px;color:#555;line-height:28px;">
Your order with order id: '.$user_mail->order_id.' is Shipped. Your order tracking url :<a href="'.$user_mail->tracking_url.'">Track URL</a> .
</p>

<p style="font-size:16px;color:#555;line-height:28px;">
We are excited to have you as part of our community.
Browse thousands of books and products at great prices.
</p>

<hr style="border:none;border-top:1px solid #eee;">

<p style="color:#666;font-size:14px;">
If you have any questions, simply reply to this email.
Our support team is always happy to help.
</p>

<p style="margin-top:35px;color:#333;">
Regards,<br>
<strong>Bivamart Team</strong>
</p>

</td>
</tr>

<tr>
<td style="background:#f8f8f8;padding:20px;text-align:center;font-size:13px;color:#777;">
Â© '.date('Y').' Bivamart. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
';


   Mail::send([], [], function ($message) use ($user_mail, $html) {

    $message->to($user_mail->email)
            ->subject('Order Status Shipped')
            ->html($html);

});
// Notification email to admin
Mail::raw(
    "Order Status Shipped.\n\n"
    ."Name: {$user_mail->name}\n"
    ."Email: {$user_mail->email}\n"
    ."Registered At: ".now(),
    function ($message) {
        $message->to('noreplybivamart@sroa.info')
                ->subject('Order Status Shipped');
    }
);



    return redirect()->back()->with('success', 'Bill Shipped successfully.');
}
public function shippedBill(Request $request)
{
    $orders = Order::where('status', 'Shipped');

    if($request->filled('date1')){
        $orders->whereDate('created_at','>=',$request->date1);
    }

    if($request->filled('date2')){
        $orders->whereDate('created_at','<=',$request->date2);
    }
    $orders = $orders->latest()->get();

    return view('admin.shippedBill', compact('orders'));
} 
public function shipDate(Request $request)
{
    $order = Order::findOrFail($request->order_id);

    $order->status = 'Delivered';
    $order->delivery_date = $request->delivery_date;

    if($order->payment_method=='COD'){
     $order->payment_status = 'Paid'; 
    }
   $user_mail = (object)[
        'email' => $order->shipping_mail,
        'name'  =>$order->shipping_name,
        'order_id'=>$order->order_id,
    ];

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Welcome to Bivamart</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:30px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">

<tr>
<td style="background:#843900;padding:25px;text-align:center;">
<h1 style="color:#ffffff;margin:0;">Bivamart</h1>
</td>
</tr>

<tr>
<td style="padding:40px;">

<h2 style="color:#333;">Welcome '.$user_mail->name.'!</h2>

<p style="font-size:16px;color:#555;line-height:28px;">
Thank you for shopping with <strong>Bivamart</strong>.
</p>
<p style="font-size:16px;color:#555;line-height:28px;">
Your order with order id: '.$user_mail->order_id.' is Delivered. Thank You for shopping with us .
</p>

<p style="font-size:16px;color:#555;line-height:28px;">
We are excited to have you as part of our community.
Browse thousands of books and products at great prices.
</p>

<hr style="border:none;border-top:1px solid #eee;">

<p style="color:#666;font-size:14px;">
If you have any questions, simply reply to this email.
Our support team is always happy to help.
</p>

<p style="margin-top:35px;color:#333;">
Regards,<br>
<strong>Bivamart Team</strong>
</p>

</td>
</tr>

<tr>
<td style="background:#f8f8f8;padding:20px;text-align:center;font-size:13px;color:#777;">
Â© '.date('Y').' Bivamart. All Rights Reserved.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>
';


   Mail::send([], [], function ($message) use ($user_mail, $html) {

    $message->to($user_mail->email)
            ->subject('Order Status Delivered')
            ->html($html);

});
// Notification email to admin
Mail::raw(
    "Order Status Delivered.\n\n"
    ."Name: {$user_mail->name}\n"
    ."Email: {$user_mail->email}\n"
    ."Registered At: ".now(),
    function ($message) {
        $message->to('noreplybivamart@sroa.info')
                ->subject('Order Status Delivered');
    }
);


    // Add Biva Points to user table
    $users = User::where('id', $order->user_id)->firstOrFail();

    $points = floor($order->total_amount / 25); // ₹25 = 1 point

    $users->biva_points += $points;
    $users->save();

    // Save transaction history
    BivaPointTransaction::create([
        'user_id'     => $users->id,
        'order_id'    => $order->order_id, // Use the string order_id if that's what you store
        'type'        => 'earned',
        'points'      => $points,
        'description' => 'Earned on delivery of Order #' . $order->order_id,
    ]);


    $order->save();



    return redirect()->back()->with('success', 'Order Delivered successfully.');
}

public function deliveredBill(Request $request)
{
    $orders = Order::where('status', 'Delivered');

    if($request->filled('date1')){
        $orders->whereDate('created_at','>=',$request->date1);
    }

    if($request->filled('date2')){
        $orders->whereDate('created_at','<=',$request->date2);
    }
    $orders = $orders->latest()->get();
    return view('admin.deliveredBill', compact('orders'));
}
public function cancelledBill()
{
    $orders = Order::where('status', 'Cancelled')->get();

    return view('admin.cancelledBill', compact('orders'));
}

//courier
public function addcourier(){
       
         //return view('admin.addproduct', ['categories' => $categories]);
        return view('admin.addcourier');


}
public function addcourier_data(Request $request){

      $validated = $request->validate([
                'name'=>'required',
                'website'=>'nullable',
              
         
        ]);
   
    Courier::create($validated);


    return redirect()->back()->with('status', 'Courier added successfully');
}

public function allcourier(){
       
 $couriers = Courier::all();

return view('admin.allcourier',compact('couriers'));


}
public function showcourier($id){

   $couriers = Courier::findOrFail($id);

return view('admin.showcourier',compact('couriers'));
 
}
public function editcourier(Request $request,$id){
   $courier = Courier::findOrFail($id);
$validated = $request->validate([
              'name'=>'required',
              'website'=>'nullable',
             
         
        ]);
            
       
    $courier->update($validated);
   
    return redirect('/admin/showcourier/'.$id)->with('success', 'courier updated successfully!');
    //return redirect()->back()->with('success', 'Author updated successfully');
}

  public function deletecourier($id){
  
   $courier = Courier::findOrFail($id);

  
        $courier->delete();
        return redirect()->back()->with('success', 'courier deleted successfully');


    } 

 //one rupee products   
public function add_onerupees_product(){

return view('admin.add_onerupees_product');
}

 public function getProducts(Request $request)
    {
        if ($request->type == 'book') {
            $products = Product::orderBy('title')->get();
        } else {
            $products = Otherproduct::orderBy('title')->get();
        }

        $options = '<option value="">Select Product</option>';

        foreach ($products as $product) {
            $options .= '<option value="'.$product->product_id.'">'.$product->title.'</option>';
        }

        return response()->json([
            'options' => $options
        ]);
    }
public function oneRupeesProduct_add(Request $request){

      $validated = $request->validate([
                'product_id'=>'required',
                'product_type'=>'required',
              
         
        ]);
   
    OneRupeeProduct::create($validated);


    return redirect()->back()->with('success', 'One rupees added successfully');
}
  public function allproduct_onerupees(){
  
   $onerupee = OneRupeeProduct::all();
   foreach ($onerupee as $item) {

    if ($item->product_type == 'book') {

        $item->product = Product::with('images')
            ->where('product_id', $item->product_id)
            ->first();

    } else {

        $item->product = Otherproduct::with('images')
            ->where('product_id', $item->product_id)
            ->first();
    }

    } 
   return view('admin.allproduct_onerupees', compact('onerupee'));


}
public function updateOneRupeesStatus(Request $request)
{
    $onerupees = OneRupeeProduct::find($request->id);

    if ($onerupees) {
        $onerupees->status = $request->status;
        $onerupees->save();

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}



public function allwishlistedProduct(){

$wishlists = Wishlist::with(['product', 'otherproduct'])->get();


return view('admin.allwishlistedProduct',compact('wishlists'));

}



}
