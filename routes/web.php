<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PostsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DoctorController;

// Route::get('/', function () {
//     return view('welcome');
//      // return "Hello world";
// });
Route:: get("/about", function(){
    // return "This is About page";
    return view("aboutpage");
});
Route ::get("/contact", function(){
    // return "This is Contact page";
    return view("contactpage");
});
Route :: get("/products", function (){
    return view("products.productspage");
});
// Route :: get("/products/redmi", function (){
//     $mobilename ="Red Mi";
//     $mobileprice = "18,500 Rs";
//     $mobileratings = "4.5/5";
//     $mobilereviews = "1200";
//     $mobilecomment = "Red Mi is a popular smartphone brand known for its affordable yet feature-rich devices. It offers a wide range of smartphones with impressive specifications, making it a favorite among budget-conscious consumers. With its sleek design, powerful performance, and competitive pricing, Red Mi has gained a strong foothold in the smartphone market, providing users with excellent value for their money.";
//     return view("products.redmipage", [
//         "name" => $mobilename,
//         "price" => $mobileprice,
//         "ratings" => $mobileratings,
//         "reviews" => $mobilereviews,
//         "comment" => $mobilecomment
//     ]);
// });
// Route :: get("/products/samsung", function(){
//     return view("products.samsungpage");
// });
// Route :: get("/products/moto", function (){
//     return view("products.motopage");
// });
// Route :: get("/products/realme", function(){
//     return view("products.realmepage");
// });
Route:: get('/products/{mobilenamefromroute}', function($mobilenamefromroute){
    //dd=> dump and die  //dynamic => it will change according to the value passed in the url
    // dd('dynamic function is called and mobile name is: '.$mobilenamefromroute);
    // dd($mobilenamefromroute);

    $name = strtolower($mobilenamefromroute);

    if ($name == 'redmi') {
        // dd("This is redmi mobile page");
        $mobilename = 'Red Mi';
        $mobilerating = '4.5/5';
        $mobileprice = '18,500 Rs';
        $mobilecomments = '1200';
    } elseif ($name == 'realme') {
        $mobilename = 'Real Me';
        $mobilerating = '4.2/5';
        $mobileprice = '15,000 Rs';
        $mobilecomments = '1000';
    } elseif ($name == 'moto') {
        $mobilename = 'Moto';
        $mobilerating = '4.0/5';
        $mobileprice = '14,000 Rs';
        $mobilecomments = '800';
    } else if($name == "samsung"){
        $mobilename = 'Samsung';
        $mobilerating = '4.8/5';
        $mobileprice = '25,000 Rs';
        $mobilecomments = '1500';
    }
    else {
        // dd("This mobile is not available in our store");
        // return "The product is not found";
        return view('products.notfoundpage', ['name'=>$mobilenamefromroute]);
    }

    //sending variable from controller to views
    return view('products.dynamicmobilepage', [
        'name' => $mobilename,
        'price' => $mobileprice,
        'ratings' => $mobilerating,
        'comments' => $mobilecomments
    ]);

});
Route::get('/greet/{username?}', function ($username="User") {
    // dd("Hello " . $username);
    return "Hello " . $username;
    // return view('greet', ['name' => $username]);
});
Route :: get("/contactus", function(){
    return view("contactpage");
});
Route :: post("/contact-us-data", function(Request $request){
    // dd($request->input()); // all input data from the form will be displayed in the form of an array
    // dd($request -> input("u_name")); // to get the value of a specific input field, we can use the input() method and pass the name of the input field as an argument

    // Save data to DB
    
});

//Posts routes
Route::resource('posts', PostsController::class); // This line defines a resourceful route for the "posts" resource, which automatically generates routes for common CRUD (Create, Read, Update, Delete) operations. The PostsController class will handle the logic for these operations, allowing you to manage posts in your application efficiently.

//Category routes
Route::resource('category', CategoryController::class); // This line defines a resourceful route for the "category" resource, which automatically generates routes for common CRUD (Create, Read, Update, Delete) operations. The CategoryController class will handle the logic for these operations, allowing you to manage categories in your application efficiently.

//Get route example
Route:: get("/", function(){
    return view('home');
});
//POST route example 
Route:: post("/formsubmitted", function(Request $request){
    $request->validate([
        'fullname'=>'required|min:3|max:30', 
        'email'=> 'required|min:3|max:30|email',
    ]);
    $fullname = $request->input("fullname");
    $email = $request->input("email");
    return "Your full name is $fullname, and your email is $email";
})->name("formsubmitted");

Route:: resource("/doctors", DoctorController::class);