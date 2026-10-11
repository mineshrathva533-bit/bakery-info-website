<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contactlist;
use App\Models\Products;
use App\Models\Category;
use App\Models\Banner;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class MainController extends Controller
{
    //
    public function index (){
        $products = Products::all();
        $data = Category::all();
        $data1 = Banner::all();
        return view('index',compact('data','products' , 'data1'));
    }

    // Validate To Top-Banner

  
    public function addbanner(Request $request){
        // Validate the request
          $request->validate([
              'heading1' => 'required',
              'heading2' => 'required',
              'paragrap' => 'required',
              'image' => 'required',
            ]);
            // dd( $request);
            // Store the images in the storage and get their paths
            // $imagePath = $request->file('image')->store('uploads', 'public');

            $imgname1='';
                if($request->hasFile('image')){

                    $img1 = $request->file('image');
                    $imgname1= $img1->getClientoriginalName();
                    $destination1="banner";
                    $img1->move($destination1,$imgname1);

                } 

            Banner::create([
                'heading1' => $request->input('heading1'),
                'heading2' => $request->input('heading2'),
                'paragrap' => $request->input('paragrap'),
                'image' => $imgname1,
            ]);
            
            session()->flash('Added');
            
            return redirect('/topbannerlist');
    }

        public function Bannerlist (){
            $data = Banner::all();
            return view ('/backend.topbanner', compact('data'));
        }

        function deletebanner($id){
            $data1 = Banner::find($id);

            $image_path = public_path('banner/'.$data1->image);

            if(file_exists($image_path)){
                unlink($image_path);
            }
            $data1->delete();    
            return back()->with('success', 'Image deleted successfully.');
            
        }
        function editbanner($id){
            $data = Banner::find($id);
            return view ('backend.editbanner',compact('data'));
        }

        function updatebanner(Request $request ){
            $product = Banner::find($request->id);
            
            // Update product fields
            $product->update($request->except([ 'image']));
            
            // Check and upload all images
            if($request->hasFile('image')){
    
                $img1 = $request->file('image');
                $imgname1= $img1->getClientoriginalName();
                $destination1="banner";
                $img1->move($destination1,$imgname1);

                $product->image=$imgname1;           
            } 
            
            // Save the product with updated image paths
            $product->save();
            
            return redirect('topbannerlist');
            
                // return back()->with('success', 'Image updated successfully.');
        }


        public function about (){
            return view('/about');
        }

        public function contact (){
            return view('/contact');
        }

        // Validate To Product-list 


        public function productlist (){
            $products = Products::all();
            return view('productlist',compact('products'));
        }
       
    
    
        public function productdetails ( $id){
            $data = Products::find($id);
            $products = Products::all();
            return view('productdetails',compact('data','products'));
    
        }


        
        public function productslist (){
            $products = Products::all();
            $data = Category::all();
            return view('/backend.product',compact('data','products'));
        }
        
        function addproducts(Request $request){
            // Validate the request
            $request->validate([
                'name' => 'required',
                'category_id' => '',
                'description' => 'required',
                'image1' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
                'image2' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
                'image3' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
                'image4' => 'image|mimes:jpg,jpeg,png,gif|max:2048',
            ]);
            // dd($request);
            // Store the image in the storage and get its path
            // $imagePath1 = $request->file('image1')->store('uploads', 'public');
            // $imagePath2 = $request->file('image2')->store('uploads', 'public');
            // $imagePath3 = $request->file('image3')->store('uploads', 'public');
            // $imagePath4 = $request->file('image4')->store('uploads', 'public');

            $imgname1='';
                if($request->hasFile('image1')){

                    $img1 = $request->file('image1');
                    $imgname1= $img1->getClientoriginalName();
                    $destination1="product";
                    $img1->move($destination1,$imgname1);

                } 
            $imgname2='';
                if($request->hasFile('image2')){

                    $img2 = $request->file('image2');
                    $imgname2= $img2->getClientoriginalName();
                    $destination2="product";
                    $img2->move($destination2,$imgname2);

                } 
            $imgname3='';
                if($request->hasFile('image3')){

                    $img3 = $request->file('image3');
                    $imgname3= $img3->getClientoriginalName();
                    $destination3="product";
                    $img3->move($destination3,$imgname3);

                } 
            $imgname4='';
                if($request->hasFile('image4')){

                    $img4 = $request->file('image4');
                    $imgname4= $img4->getClientoriginalName();
                    $destination4="product";
                    $img4->move($destination4,$imgname4);

                } 
    
            // Save the path in the database
            Products::create([
                'name' => $request->input('name'),
                'category_id' => $request->input('category_id'),
                'description' => $request->input('description'),
                'price' => $request->input('price', 450.00),
                'mrp' => $request->input('mrp', 500.00),
                'weight' => $request->input('weight', '500g Box'),
                'badge' => $request->input('badge', 'Pure Desi Ghee'),
                'is_veg' => 1,
                'rating' => 4.9,
                'reviews_count' => 120,
                'image1' => $imgname1,
                'image2' => $imgname2,
                'image3' => $imgname3,
                'image4' => $imgname4,
            ]);
            // Handle the image upload
        
            return redirect('/productslist');
    
        }
         
        function updateproduct(Request $request ){
            // Find the product
                $product = Products::find($request->id);

                // Update product fields
                $product->update($request->except([ 'image1', 'image2', 'image3', 'image4']));

                // Check and upload all images

                if($request->hasFile('image1')){
    
                    $img1 = $request->file('image1');
                    $imgname1= $img1->getClientoriginalName();
                    $destination1="product";
                    $img1->move($destination1,$imgname1);
    
                    $product->image1=$imgname1;           
                } 

                if($request->hasFile('image2')){
    
                    $img2 = $request->file('image2');
                    $imgname2= $img2->getClientoriginalName();
                    $destination2="product";
                    $img2->move($destination2,$imgname2);
    
                    $product->image2=$imgname2;           
                } 
                if($request->hasFile('image3')){
    
                    $img3 = $request->file('image3');
                    $imgname3= $img3->getClientoriginalName();
                    $destination3="product";
                    $img3->move($destination3,$imgname3);
    
                    $product->image3=$imgname3;           
                } 
                if($request->hasFile('image4')){
    
                    $img4 = $request->file('image4');
                    $imgname4= $img4->getClientoriginalName();
                    $destination4="product";
                    $img4->move($destination4,$imgname4);
    
                    $product->image4=$imgname4;           
                } 


                // Save the product with updated image paths
                $product->save();

                return redirect('productslist');
                
                    // return back()->with('success', 'Image updated successfully.');
        }

        function editproduct($id){
            $product = Products::find($id);
            $data = Category::all();
            return view ('backend.editproduct',compact('data','product'));
        }


        function deleteproduct($id){
            $products = Products::find($id);
            $image_path = public_path('product/'.$products->image);

            if(file_exists($image_path)){
                unlink($image_path);
            }
            $products->delete();    
            return back()->with('success', 'Image deleted successfully.');
        
        }
    
       
        
      
   

        // Validate To Top-Categoryproduct

         public function categorylist (){
            $data = Category::all();
            return view ('/backend.category', compact('data'));
            }
        
    
         public function addcategory(Request $request) {
            //  Validate the request
               $request->validate([
                   'name' => 'required',
                   'image' => 'required',
                 ]);
                 // dd( $request);
                 // Store the images in the storage and get their paths
                //  $imagePath = $request->file('image')->store('uploads', 'public');

                $imgname1='';
                if($request->hasFile('image')){

                    $img1 = $request->file('image');
                    $imgname1= $img1->getClientoriginalName();
                    $destination1="category";
                    $img1->move($destination1,$imgname1);

                } 

                 Category::create([
                     'name' => $request->input('name'),
                     'image' => $imgname1,
                 ]);
                 
                 session()->flash('Added');
                 
                 return redirect('/Categorylist');
             }

            public function Categoryproducts ($id){
                $data = Category::find($id);
                $products = Products::where('category_id',$id)->get();
                return view('categorylist',compact('products','data'));
                
            }
    
            function updatecategory(Request $request ){
                // Find the product
                $product = Category::find($request->id);
        
                // Update product fields
                $product->update($request->except([ 'image']));
        
                // Check and upload all images
        
                if($request->hasFile('image')){
    
                    $img1 = $request->file('image');
                    $imgname1= $img1->getClientoriginalName();
                    $destination1="category";
                    $img1->move($destination1,$imgname1);
    
                    $product->image=$imgname1;           
                } 
                // Save the product with updated image paths
                $product->save();
        
                return redirect('Categorylist');
        
                    // return back()->with('success', 'Image updated successfully.');
             }

             function editcategory($id){
                 $data = Category::find($id);
                 return view ('backend.editcategory',compact('data'));
             }


             function deletecategory($id){
                $products = Category::find($id);

                $image_path = public_path('category/'.$products->image);

                if(file_exists($image_path)){
                    unlink($image_path);
                }
                $products->delete();    
                return back()->with('success', 'Image deleted successfully.');
            }
  
             // Validate To Top-contact List

             public function addcontact(Request $request)
             {
         
                 Contactlist::create([
                     'name' => $request->name,
                     'email' => $request->email,
                     'subject' => $request->subject,
                     'message' => $request->message,
                 ]);
                 
                 session()->flash('Added');
                 
                 return redirect('/contact');
             }
             
             
             public function deshboard (){
                 $data = Contactlist::all();
                 return view('/backend.deshboard',compact('data'));
             }


             public function mainlogin(){
                return view('backend.login');
             }

             public function login(Request $request)
             {
                 $credentials = $request->validate([
                     'email' => ['required', 'email'],
                     'password' => ['required'],
                 ]);
         
                 if (Auth::attempt($credentials)) {
                     $request->session()->regenerate();
                     return redirect('admin');
                 }
         
                 return back()->withErrors([
                     'email' => 'The provided credentials do not match our records.',
                 ])->withInput();
             }
         
             public function check()
             {
                 if (Auth::check()) {
                     return redirect()->route('deshboard');
                 }
                 
         
                 return redirect()->route('deshboard');
             }
         
             public function logout(Request $request)
             {
                 Auth::logout();
         
                 $request->session()->invalidate();
                 $request->session()->regenerateToken();
         
                 return redirect()->route('login');
             }
             

    public function settings()
    {
        $setting = \App\Models\Setting::first();
        if (!$setting) {
            $setting = \App\Models\Setting::create([
                'company_name' => 'Mohanlalji & Sons',
                'tagline' => 'Royal Confectionery • Est. 1974',
                'logo' => 'logo.png',
                'phone' => '+91 79471 46962',
                'whatsapp' => '917947146962',
                'email' => 'contact@mohanlaljisons.com',
                'address' => 'Heritage Sweets Lane, Near Royal Chowk, Ahmedabad, Gujarat 380001',
                'timing' => 'Mon - Sun: 09:00 AM – 10:00 PM',
                'about_text' => 'Handcrafting celebratory pure Desi Ghee Indian sweets, authentic farsan, and royal dry fruit gift hampers since 1974 with time-honored recipes.',
                'instagram_link' => 'https://www.instagram.com/mohanlaljisons',
                'facebook_link' => 'https://www.facebook.com/mohanlaljisons',
            ]);
        }
        $user = \Illuminate\Support\Facades\Auth::user();
        return view('backend.settings', compact('setting', 'user'));
    }

    public function updatesettings(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:4096',
        ]);

        $setting = \App\Models\Setting::first();
        if (!$setting) {
            $setting = new \App\Models\Setting();
        }

        $setting->company_name = $request->input('company_name');
        $setting->tagline = $request->input('tagline');
        $setting->phone = $request->input('phone');
        $setting->whatsapp = $request->input('whatsapp');
        $setting->email = $request->input('email');
        $setting->address = $request->input('address');
        $setting->timing = $request->input('timing');
        $setting->about_text = $request->input('about_text');
        $setting->instagram_link = $request->input('instagram_link');
        $setting->facebook_link = $request->input('facebook_link');

        if ($request->hasFile('logo')) {
            $logoFile = $request->file('logo');
            $logoName = 'logo_' . time() . '.' . $logoFile->getClientOriginalExtension();
            $logoFile->move(public_path('img'), $logoName);
            $setting->logo = $logoName;
        }

        $setting->save();
        session()->flash('settings_success', 'Company details and brand logo have been updated successfully!');
        return back();
    }

    public function updateprofile(\Illuminate\Http\Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:4096',
        ]);

        $user->name = $request->input('name');
        $user->email = $request->input('email');

        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->input('password'));
        }

        if ($request->hasFile('image')) {
            $avatarFile = $request->file('image');
            $avatarName = 'admin_' . time() . '.' . $avatarFile->getClientOriginalExtension();
            $avatarFile->move(public_path('img'), $avatarName);
            $user->image = $avatarName;
        }

        $user->save();
        session()->flash('profile_success', 'Admin executive profile and photo updated successfully!');
        return back();
    }
}

