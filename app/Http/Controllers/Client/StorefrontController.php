<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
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
            $categoryId = Category::where('slug', $category)->value('id');

            if ($categoryId) {
                $productsQuery->where('category_id', $categoryId);
            }
        }

        switch ($sort) {
            case 'new':
                $productsQuery->orderBy('created_at', 'desc');
                break;
            case 'price-up':
                $productsQuery->orderByRaw('CASE WHEN discount > 0 AND discount < price THEN discount ELSE price END ASC');
                break;
            case 'price-down':
                $productsQuery->orderByRaw('CASE WHEN discount > 0 AND discount < price THEN discount ELSE price END DESC');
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
        return view('client.pages.contact');
    }
}
