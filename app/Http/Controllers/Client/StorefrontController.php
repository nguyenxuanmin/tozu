<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\About;
use App\Models\Category;
use App\Models\Product;
use App\Models\Article;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home()
    {
        $sliders = Slider::orderBy('created_at','desc')->limit(4)->get();
        $about = About::first();
        $categories = Category::orderBy('created_at','desc')->limit(4)->get();
        $products = Product::with('category')->orderBy('created_at','desc')->limit(8)->get();
        $articles = Article::orderBy('created_at','desc')->limit(3)->get();
        return view('client.pages.home', [
            'sliders' => $sliders,
            'about' => $about,
            'categories' => $categories,
            'products' => $products,
            'featuredProducts' => array_slice($this->getProducts(), 2, 4),
            'articles' => $articles,
        ]);
    }

    public function about()
    {
        return view('client.pages.about');
    }

    public function products(Request $request)
    {
        $products = $this->getProducts();
        $keyword = trim((string) $request->query('keyword', ''));
        $category = trim((string) $request->query('category', ''));

        if ($keyword !== '') {
            $products = array_values(array_filter($products, function ($product) use ($keyword) {
                return mb_stripos($product['name'], $keyword) !== false
                    || mb_stripos($product['code'], $keyword) !== false;
            }));
        }

        if ($category !== '') {
            $products = array_values(array_filter($products, fn ($product) => $product['category_slug'] === $category));
        }

        return view('client.pages.products', [
            'products' => $products,
            'categories' => $this->categories(),
            'keyword' => $keyword,
            'activeCategory' => $category,
        ]);
    }

    public function productDetail(string $slug)
    {
        $products = $this->getProducts();
        $product = collect($products)->firstWhere('slug', $slug) ?? $products[0];

        return view('client.pages.product-detail', [
            'product' => $product,
            'relatedProducts' => array_values(array_filter($products, fn ($item) => $item['slug'] !== $product['slug'])),
        ]);
    }

    public function cart()
    {
        return view('client.pages.cart', [
            'cartItems' => array_slice($this->getProducts(), 0, 3),
        ]);
    }

    public function checkout()
    {
        return view('client.pages.checkout', [
            'cartItems' => array_slice($this->getProducts(), 0, 2),
        ]);
    }

    public function orderSuccess()
    {
        return view('client.pages.order-success');
    }

    public function news()
    {
        return view('client.pages.news', [
            'articles' => $this->articles(),
        ]);
    }

    public function articleDetail(string $slug)
    {
        $articles = $this->articles();
        $article = collect($articles)->firstWhere('slug', $slug) ?? $articles[0];

        return view('client.pages.article-detail', [
            'article' => $article,
            'relatedArticles' => array_values(array_filter($articles, fn ($item) => $item['slug'] !== $article['slug'])),
        ]);
    }

    public function contact()
    {
        return view('client.pages.contact');
    }

    private function sliders(): array
    {
        try {
            $sliders = Slider::orderBy('created_at', 'desc')->limit(4)->get();
            if ($sliders->isNotEmpty()) {
                return $sliders->map(fn ($slider) => [
                    'image' => asset('storage/sliders/' . $slider->image),
                    'title' => 'Không gian bếp chuẩn Nhật',
                    'subtitle' => 'Thiết bị bền đẹp, tinh gọn và dễ sử dụng mỗi ngày.',
                ])->toArray();
            }
        } catch (\Throwable $exception) {
        }

        return [
            [
                'image' => asset('template/thumbs/1366x768x1/upload/photo/3-44100.jpg'),
                'title' => 'Thiết bị bếp và phòng tắm cao cấp',
                'subtitle' => 'Giữ tinh thần Shigeru: tối giản, chắc chắn và sang trọng.',
            ],
            [
                'image' => asset('template/thumbs/1366x768x1/upload/photo/2-2701.jpg'),
                'title' => 'Giải pháp đồng bộ cho căn bếp hiện đại',
                'subtitle' => 'Chậu rửa, vòi, phụ kiện và mặt bàn được tuyển chọn kỹ.',
            ],
            [
                'image' => asset('template/thumbs/1366x768x1/upload/photo/1-4270.jpg'),
                'title' => 'Tư vấn đúng nhu cầu, giao hàng nhanh',
                'subtitle' => 'Hỗ trợ chọn sản phẩm phù hợp công trình và ngân sách.',
            ],
        ];
    }

    private function categories(): array
    {
        try {
            $categories = Category::orderBy('name')->get();
            if ($categories->isNotEmpty()) {
                return $categories->map(fn ($category) => [
                    'name' => $category->name,
                    'slug' => $category->slug ?? str($category->name)->slug()->toString(),
                ])->toArray();
            }
        } catch (\Throwable $exception) {
        }

        return [
            ['name' => 'Chậu rửa bát Shigeru', 'slug' => 'chau-rua-bat-shigeru'],
            ['name' => 'Vòi rửa bát KVK', 'slug' => 'voi-rua-bat-kvk'],
            ['name' => 'Vòi lavabo', 'slug' => 'voi-lavabo'],
            ['name' => 'Phụ kiện tủ bếp', 'slug' => 'phu-kien-tu-bep'],
        ];
    }

    private function getProducts(): array
    {
        try {
            $products = Product::with(['category', 'productImages'])->orderBy('created_at', 'desc')->limit(24)->get();
            if ($products->isNotEmpty()) {
                return $products->map(function ($product) {
                    $image = $product->image
                        ? asset('storage/products/' . $product->image)
                        : asset('library/admin/default-image.png');

                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'code' => $product->code ?? 'SP-' . $product->id,
                        'slug' => $product->slug,
                        'category' => $product->category->name ?? 'Sản phẩm',
                        'category_slug' => $product->category->slug ?? 'san-pham',
                        'image' => $image,
                        'gallery' => collect([$image])->merge($product->productImages->map(fn ($item) => asset('storage/products/' . $item->image)))->toArray(),
                        'price' => (int) ($product->price ?? 0),
                        'old_price' => (int) ($product->discount ?? 0),
                        'summary' => strip_tags($product->content ?? 'Sản phẩm được chọn lọc cho không gian bếp và phòng tắm hiện đại.'),
                    ];
                })->toArray();
            }
        } catch (\Throwable $exception) {
        }

        return [
            $this->sampleProduct('Vòi hoa sen KVK KM800WT', 'voi-hoa-sen-kvk-km800', 'Vòi hoa sen KVK', 'voi-rua-bat-kvk', 'template/watermark/product/440x440x1/upload/product/avatar-kf3180-2756.jpg', 6500000, 13440000),
            $this->sampleProduct('Chậu rửa bát 1 hố Shigeru GX-K FS', 'chau-rua-bat-shigeru-gx-k-fs', 'Chậu rửa bát Shigeru', 'chau-rua-bat-shigeru', 'template/watermark/product/440x440x1/upload/product/sale-gx-k-9073.jpg', 18800000, 22000000),
            $this->sampleProduct('Vòi rửa bát TOTO TKS05305JA', 'voi-rua-bat-toto-tks05305ja', 'Vòi rửa bát KVK', 'voi-rua-bat-kvk', 'template/watermark/product/440x440x1/upload/product/voi-rua-bat-toto-tks05305ja-6133.jpg', 4200000, 5100000),
            $this->sampleProduct('Mặt bàn đảo liền khối', 'mat-ban-dao-lien-khoi', 'Phụ kiện tủ bếp', 'phu-kien-tu-bep', 'template/watermark/product/440x440x1/upload/product/island-1764-6570.png', 0, 0),
            $this->sampleProduct('Liner-down Box 900 Black', 'liner-down-box-900-black', 'Phụ kiện tủ bếp', 'phu-kien-tu-bep', 'template/watermark/product/440x440x1/upload/product/liner-down-box-900b-4403.jpg', 7200000, 8500000),
            $this->sampleProduct('Vòi Lavabo KVK FSL120DET', 'voi-lavabo-kvk-fsl120det', 'Vòi lavabo', 'voi-lavabo', 'template/watermark/product/440x440x1/upload/product/fcm-dk-fs-4653.jpg', 3600000, 4200000),
            $this->sampleProduct('Chậu rửa bát Toyoura N760ZWT-EB', 'chau-rua-bat-toyoura-n760zwt-eb', 'Chậu rửa bát Shigeru', 'chau-rua-bat-shigeru', 'template/watermark/product/440x440x1/upload/product/avtar-voi-rua-bat-toto-tkn34pbta-1401.png', 9800000, 11800000),
            $this->sampleProduct('Vòi rửa bát KVK KM5021T', 'voi-rua-bat-kvk-km5021t', 'Vòi rửa bát KVK', 'voi-rua-bat-kvk', 'template/watermark/product/440x440x1/upload/product/km5021t-9405.jpg', 5100000, 6500000),
        ];
    }

    private function sampleProduct(string $name, string $slug, string $category, string $categorySlug, string $image, int $price, int $oldPrice): array
    {
        $imageUrl = asset($image);

        return [
            'id' => crc32($slug),
            'name' => $name,
            'code' => strtoupper(substr(md5($slug), 0, 8)),
            'slug' => $slug,
            'category' => $category,
            'category_slug' => $categorySlug,
            'image' => $imageUrl,
            'gallery' => [$imageUrl, asset('template/watermark/product/440x440x1/upload/product/km6101-1055.jpg'), asset('template/watermark/product/440x440x1/upload/product/km6061-2167.jpg')],
            'price' => $price,
            'old_price' => $oldPrice,
            'summary' => 'Thiết kế tinh gọn, bề mặt hoàn thiện sắc nét, phù hợp cho không gian bếp và phòng tắm cao cấp.',
        ];
    }

    private function articles(): array
    {
        try {
            $articles = Article::orderBy('created_at', 'desc')->limit(12)->get();
            if ($articles->isNotEmpty()) {
                return $articles->map(fn ($article) => [
                    'title' => $article->title,
                    'slug' => $article->slug,
                    'image' => $article->image ? asset('storage/articles/' . $article->image) : asset('library/admin/default-image.png'),
                    'date' => optional($article->created_at)->format('d/m/Y'),
                    'description' => strip_tags($article->description ?? $article->content ?? ''),
                    'content' => $article->content ?? '',
                ])->toArray();
            }
        } catch (\Throwable $exception) {
        }

        return [
            [
                'title' => 'Cách chọn chậu rửa phù hợp với diện tích bếp',
                'slug' => 'cach-chon-chau-rua-phu-hop',
                'image' => asset('template/thumbs/683x520x1/upload/news/avatar-bai-viet-so-sanh-2-bo-xa2-3292.jpg'),
                'date' => '13/07/2026',
                'description' => 'Gợi ý chọn kích thước, chất liệu và phụ kiện đi kèm để bếp gọn hơn.',
                'content' => '<p>Chậu rửa nên được chọn theo thói quen nấu nướng, chiều rộng mặt đá và vị trí đường nước. Với bếp nhỏ, kiểu một hố sâu giúp thao tác linh hoạt; với bếp gia đình, kiểu hai hố hỗ trợ sơ chế và rửa song song.</p>',
            ],
            [
                'title' => 'Vì sao thiết bị Nhật được ưa chuộng trong căn hộ hiện đại',
                'slug' => 'vi-sao-thiet-bi-nhat-duoc-ua-chuong',
                'image' => asset('template/thumbs/683x520x1/upload/news/voi-hoa-sen-kvk-8-9607.jpg'),
                'date' => '12/07/2026',
                'description' => 'Độ bền, sự tinh giản và trải nghiệm sử dụng là các yếu tố nổi bật.',
                'content' => '<p>Các sản phẩm phong cách Nhật thường tập trung vào độ bền, thao tác nhẹ và chi tiết hoàn thiện kín đáo. Đây là lý do chúng phù hợp với các công trình cần dùng lâu dài.</p>',
            ],
            [
                'title' => 'Lưu ý khi bảo quản vòi và phụ kiện inox',
                'slug' => 'luu-y-khi-bao-quan-voi-va-phu-kien-inox',
                'image' => asset('template/thumbs/683x520x1/upload/news/vietbuild-t6-26-6118.jpg'),
                'date' => '10/07/2026',
                'description' => 'Một vài thói quen nhỏ giúp bề mặt sản phẩm luôn sáng và sạch.',
                'content' => '<p>Nên vệ sinh bằng khăn mềm, tránh hóa chất tẩy mạnh và lau khô sau khi sử dụng. Việc này giúp hạn chế vệt nước và bảo vệ lớp hoàn thiện bề mặt.</p>',
            ],
        ];
    }
}
