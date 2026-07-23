<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\About;
use App\Models\Category;
use App\Models\Product;
use App\Models\Project;
use App\Models\Article;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Contact;
use App\Models\Subscriber;

class StorefrontController extends Controller
{
    public function home()
    {
        $sliders = Slider::orderBy('created_at','desc')->limit(4)->get();
        $about = About::first();
        $categories = Category::orderBy('created_at','desc')->limit(4)->get();
        $products = Product::with('category')->orderBy('created_at','desc')->limit(8)->get();
        $projects = Project::orderBy('created_at','desc')->limit(4)->get();
        $articles = Article::orderBy('created_at','desc')->limit(3)->get();
        return view('client.pages.home', [
            'sliders' => $sliders,
            'about' => $about,
            'categories' => $categories,
            'products' => $products,
            'projects' => $projects,
            'articles' => $articles
        ]);
    }

    public function about()
    {
        $about = About::first();
        return view('client.pages.about',[
            'about' => $about
        ]);
    }

    public function products(Request $request)
    {
        $title = 'Sản phẩm';
        $keyword = trim((string) $request->query('keyword', ''));
        $category = trim((string) $request->query('category', ''));
        $sort = trim((string) $request->query('sort', ''));

        $productsQuery = Product::with('category');

        if ($keyword !== '') {
            $productsQuery->where(function ($query) use ($keyword) {
                $query->where('name', 'LIKE', '%' . $keyword . '%')
                    ->orWhere('code', 'LIKE', '%' . $keyword . '%');
            });
        }

        if ($category !== '') {
            $categoryData = Category::where('slug', $category)->firstOrFail();
            $title = $categoryData->name;
            if ($categoryData) {
                $productsQuery->where('category_id', $categoryData->id);
            }
        }

        switch ($sort) {
            case 'new':
                $productsQuery->orderBy('created_at', 'desc');
                break;
            case 'price-up':
                $productsQuery->orderByRaw('CASE WHEN discount > 0 AND discount < price THEN discount ELSE price END DESC');
                break;
            case 'price-down':
                $productsQuery->orderByRaw('CASE WHEN discount > 0 AND discount < price THEN discount ELSE price END ASC');
                break;
            default:
                $productsQuery->orderBy('name', 'asc');
                break;
        }

        $products = $productsQuery->paginate(12);

        return view('client.pages.products', [
            'products' => $products,
            'keyword' => $keyword,
            'activeCategory' => $category,
            'sort' => $sort,
            'title' => $title
        ]);
    }

    public function productDetail(string $slug)
    {
        $products = Product::with('category')
            ->where('slug','<>',$slug)
            ->orderBy('name','asc')->limit(4)->get();
        $product = Product::with('category','productDetails','productImages')->where('slug',$slug)->firstOrFail();

        return view('client.pages.product-detail', [
            'product' => $product,
            'relatedProducts' => $products,
        ]);
    }

    public function cart()
    {
        return view('client.pages.cart');
    }

    public function checkout()
    {
        return view('client.pages.checkout');
    }

    public function orderSuccess()
    {
        return view('client.pages.order-success');
    }

    public function processOrder(Request $request)
    {   
        $code = 'DH' . strtoupper(Str::random(8));
        $name = $request->name;
        $phone = $request->phone;
        $email = $request->email;
        $city = $request->city;
        $address = $request->address;
        $note = $request->note;
        $total = $request->total;
        $cart_items = json_decode($request->cart_items);

        if (empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'Họ và tên không được để trống.'
            ]);
        }
        
        if (empty($phone)) {
            return response()->json([
                'success' => false,
                'message' => 'Số điện thoại không được để trống.'
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'phone' => [
                    'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/'
                ]
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Số điện thoại không đúng định dạng.'
                ]);
            }
        }

        if (empty($address)) {
            return response()->json([
                'success' => false,
                'message' => 'Địa chỉ không được để trống.'
            ]);
        }

        $order = new Order();
        $order->code = $code;
        $order->total = $total;
        $order->receiver_name = $name;
        $order->receiver_phone = $phone;
        $order->receiver_email = $email;
        $order->receiver_city = $city;
        $order->receiver_address = $address;
        $order->note = $note;
        $order->save();

        foreach ($cart_items as $cart_item) {
            $orderItem = new OrderItem();
            $orderItem->quantity = $cart_item->quantity;
            $orderItem->price = $cart_item->price;
            $orderItem->subtotal = ($cart_item->quantity*$cart_item->price);
            $orderItem->product_id = $cart_item->id;
            $orderItem->order_id = $order->id;
            $orderItem->save();
        }
        
        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function news()
    {
        $articles = Article::orderBy('created_at','desc')->paginate(12);
        return view('client.pages.news', [
            'articles' => $articles,
        ]);
    }

    public function articleDetail(string $slug)
    {
        $articles = Article::where('slug','<>',$slug)->orderBy('created_at','desc')->limit(6)->get();
        $article = Article::where('slug',$slug)->firstOrFail();

        return view('client.pages.article-detail', [
            'article' => $article,
            'relatedArticles' => $articles,
        ]);
    }

    public function projects()
    {
        $projects = Project::orderBy('created_at','desc')->paginate(12);
        return view('client.pages.projects',[
            'projects' => $projects,
        ]);
    }

    public function projectDetail(string $slug)
    {
        $projects = Project::where('slug','<>',$slug)->orderBy('created_at','desc')->limit(6)->get();
        $project = Project::where('slug',$slug)->firstOrFail();

        return view('client.pages.project-detail', [
            'project' => $project,
            'relatedProjects' => $projects,
        ]);
    }

    public function contact()
    {
        $products = Product::orderBy('name','asc')->get();
        return view('client.pages.contact',[
            'products' => $products
        ]);
    }

    public function processContact(Request $request)
    { 
        $name = $request->name;
        $phone = $request->phone;
        $email = $request->email;
        $productId = $request->product;
        $note = $request->note;

        if (empty($name)) {
            return response()->json([
                'success' => false,
                'message' => 'Họ và tên không được để trống.'
            ]);
        }
        
        if (empty($phone)) {
            return response()->json([
                'success' => false,
                'message' => 'Số điện thoại không được để trống.'
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'phone' => [
                    'regex:/^(0|\+84)(3|5|7|8|9)[0-9]{8}$/'
                ]
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Số điện thoại không đúng định dạng.'
                ]);
            }
        }

        $contact = new Contact();
        $contact->name = $name;
        $contact->phone = $phone;
        $contact->email = $email;
        $contact->product_id = $productId;
        $contact->note = $note;
        $contact->save();
        
        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }

    public function processSubscriber(Request $request)
    { 
        $email = $request->email;
        if (empty($email)) {
            return response()->json([
                'success' => false,
                'message' => 'Email không được để trống.'
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'email' => [
                    'email:rfc,dns'
                ]
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email không đúng định dạng.'
                ]);
            }
        }

        $emailExist = Subscriber::where('email',$email)->first();
        
        if ($emailExist) {
            return response()->json([
                'success' => false,
                'message' => 'Email đã được đăng ký.'
            ]);
        }

        $subscriber = new Subscriber();
        $subscriber->email = $email;
        $subscriber->save();
        
        return response()->json([
            'success' => true,
            'message' => ""
        ]);
    }
}
