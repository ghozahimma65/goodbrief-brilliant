<?php

use Illuminate\Support\Facades\Route;

// Static mock database of 12 luxury products
$products = [
    [
        'slug' => 'tailored-navy-suit',
        'name' => 'Tailored Navy Suit',
        'category' => 'Suits',
        'price' => '$650.00',
        'price_num' => 650.0,
        'image' => 'images/prod_navy_suit.jpg',
        'images' => [
            'images/prod_navy_suit.jpg',
            'images/prod_shirt.jpg',
            'images/prod_trousers.jpg'
        ],
        'description' => 'A masterclass in modern tailoring. This slim-fit suit is crafted from premium super-120s Italian virgin wool, featuring structured shoulders, clean notch lapels, and double vents.',
        'sizes' => ['46R', '48R', '50R', '52R', '54R'],
        'fabric' => '100% Super-120s Italian Virgin Wool. Lined with 100% Cupro.',
        'care' => 'Dry clean only. Gentle steam when needed.',
        'date' => '2026-07-20',
    ],
    [
        'slug' => 'double-breasted-suit',
        'name' => 'Double-Breasted Premium Suit',
        'category' => 'Suits',
        'price' => '$720.00',
        'price_num' => 720.0,
        'image' => 'images/prod_double_suit.jpg',
        'images' => [
            'images/prod_double_suit.jpg',
            'images/prod_shirt.jpg',
            'images/prod_boots.jpg'
        ],
        'description' => 'A bold statement of classic sophistication. Featuring a traditional 6x2 button stance, sharp peak lapels, and a structured fit, this suit is designed for high-profile business affairs.',
        'sizes' => ['48R', '50R', '52R', '54R'],
        'fabric' => '95% Wool, 5% Cashmere. Lined with 100% Silk.',
        'care' => 'Dry clean only. Do not iron directly.',
        'date' => '2026-07-18',
    ],
    [
        'slug' => 'structured-wool-blazer',
        'name' => 'Structured Wool Blazer',
        'category' => 'Blazers',
        'price' => '$380.00',
        'price_num' => 380.0,
        'image' => 'images/prod_blazer.jpg',
        'images' => [
            'images/prod_blazer.jpg',
            'images/prod_shirt.jpg',
            'images/prod_trousers.jpg'
        ],
        'description' => 'An elegant, slim-fitting blazer tailored from fine Italian wool. Designed with custom horn buttons, structured shoulders, and a clean silhouette suitable for executive boardrooms.',
        'sizes' => ['S', 'M', 'L', 'XL'],
        'fabric' => '100% Virgin Wool. Lined with 100% Viscose.',
        'care' => 'Dry clean only. Warm iron under press cloth.',
        'date' => '2026-07-15',
    ],
    [
        'slug' => 'tweed-wool-blazer',
        'name' => 'Tweed Wool Blazer',
        'category' => 'Blazers',
        'price' => '$420.00',
        'price_num' => 420.0,
        'image' => 'images/prod_tweed_blazer.jpg',
        'images' => [
            'images/prod_tweed_blazer.jpg',
            'images/prod_trousers.jpg',
            'images/prod_boots.jpg'
        ],
        'description' => 'An heritage-inspired staple updated for the modern office. This unstructured blazer is woven in a rich tweed pattern from merino wool, featuring patch pockets and soft shoulder pads.',
        'sizes' => ['S', 'M', 'L', 'XL'],
        'fabric' => '85% Merino Wool, 15% Nylon for durability.',
        'care' => 'Dry clean only. Do not tumble dry.',
        'date' => '2026-07-14',
    ],
    [
        'slug' => 'cotton-poplin-shirt',
        'name' => 'Cotton Poplin Oxford Shirt',
        'category' => 'Shirts',
        'price' => '$130.00',
        'price_num' => 130.0,
        'image' => 'images/prod_shirt.jpg',
        'images' => [
            'images/prod_shirt.jpg',
            'images/prod_trousers.jpg',
            'images/prod_blazer.jpg'
        ],
        'description' => 'A wardrobe essential. Crafted from double-twisted organic cotton poplin, this shirt features a crisp spread collar, mother-of-pearl buttons, and structured cuffs.',
        'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
        'fabric' => '100% Organic Long-Staple Cotton.',
        'care' => 'Machine wash warm. Hang dry. Iron while damp.',
        'date' => '2026-07-12',
    ],
    [
        'slug' => 'relaxed-linen-shirt',
        'name' => 'Relaxed Linen Shirt',
        'category' => 'Shirts',
        'price' => '$110.00',
        'price_num' => 110.0,
        'image' => 'images/prod_linen_shirt.jpg',
        'images' => [
            'images/prod_linen_shirt.jpg',
            'images/prod_trousers.jpg',
            'images/prod_leather_bag.jpg'
        ],
        'description' => 'Designed for elevated comfort. This button-down is tailored from French flax linen that has been pre-washed for ultimate softness. Finished with a relaxed, breathable drape.',
        'sizes' => ['S', 'M', 'L', 'XL'],
        'fabric' => '100% French Flax Linen.',
        'care' => 'Machine wash cold on gentle cycle. Lay flat to dry.',
        'date' => '2026-07-08',
    ],
    [
        'slug' => 'minimal-silk-blouse',
        'name' => 'Minimalist Silk Blouse',
        'category' => 'Shirts',
        'price' => '$160.00',
        'price_num' => 160.0,
        'image' => 'images/prod_silk_blouse.jpg',
        'images' => [
            'images/prod_silk_blouse.jpg',
            'images/prod_trousers.jpg',
            'images/prod_leather_bag.jpg'
        ],
        'description' => 'Luxury simplified. Woven from heavy mulberry silk, this blouse features a concealed button placket, drop shoulders, and a fluid silhouette that flows beautifully with movement.',
        'sizes' => ['XS', 'S', 'M', 'L'],
        'fabric' => '100% Grade-A Mulberry Silk.',
        'care' => 'Hand wash cold with silk detergent. Dry flat in shade.',
        'date' => '2026-07-06',
    ],
    [
        'slug' => 'pleated-tailored-trousers',
        'name' => 'Pleated Tailored Trousers',
        'category' => 'Trousers',
        'price' => '$220.00',
        'price_num' => 220.0,
        'image' => 'images/prod_trousers.jpg',
        'images' => [
            'images/prod_trousers.jpg',
            'images/prod_shirt.jpg',
            'images/prod_boots.jpg'
        ],
        'description' => 'Designed with double front pleats and side adjusters, these trousers offer a tailored fit with a modern taper. Finished with an elegant, clean-cut drape.',
        'sizes' => ['46', '48', '50', '52', '54'],
        'fabric' => '98% Virgin Wool, 2% Lycra.',
        'care' => 'Dry clean only. Low heat steam.',
        'date' => '2026-07-11',
    ],
    [
        'slug' => 'structured-slim-chinos',
        'name' => 'Structured Slim Chinos',
        'category' => 'Trousers',
        'price' => '$180.00',
        'price_num' => 180.0,
        'image' => 'images/prod_chinos.jpg',
        'images' => [
            'images/prod_chinos.jpg',
            'images/prod_shirt.jpg',
            'images/prod_boots.jpg'
        ],
        'description' => 'A clean-cut, versatile wardrobe standard. Made from organic cotton twill with a touch of stretch for day-long flexibility, featuring button-through welt pockets.',
        'sizes' => ['30', '32', '34', '36'],
        'fabric' => '97% Organic Cotton, 3% Elastane.',
        'care' => 'Machine wash cold inside out. Tumble dry low.',
        'date' => '2026-07-05',
    ],
    [
        'slug' => 'italian-leather-boots',
        'name' => 'Italian Leather Chelsea Boots',
        'category' => 'Accessories',
        'price' => '$310.00',
        'price_num' => 310.0,
        'image' => 'images/prod_boots.jpg',
        'images' => [
            'images/prod_boots.jpg',
            'images/prod_trousers.jpg',
            'images/prod_leather_bag.jpg'
        ],
        'description' => 'Premium Chelsea boots handcrafted in Tuscany. Woven from full-grain calfskin leather that develops a unique patina over time, fitted with robust elastic side panels.',
        'sizes' => ['40', '41', '42', '43', '44'],
        'fabric' => '100% Full-Grain Calfskin Upper. Leather Sole.',
        'care' => 'Condition occasionally. Use shoe trees. Keep dry.',
        'date' => '2026-07-04',
    ],
    [
        'slug' => 'premium-leather-bag',
        'name' => 'Premium Leather Weekend Bag',
        'category' => 'Accessories',
        'price' => '$280.00',
        'price_num' => 280.0,
        'image' => 'images/prod_leather_bag.jpg',
        'images' => [
            'images/prod_leather_bag.jpg',
            'images/prod_boots.jpg',
            'images/prod_leather_belt.jpg'
        ],
        'description' => 'The ultimate travel companion. A structured weekend duffel crafted from pebbled Italian leather, featuring solid brass hardware, double zip closure, and a detachable shoulder strap.',
        'sizes' => ['One Size'],
        'fabric' => '100% Pebbled Bovine Leather. Cotton lining.',
        'care' => 'Wipe with soft damp cloth. Store in dustbag.',
        'date' => '2026-07-02',
    ],
    [
        'slug' => 'tanned-leather-belt',
        'name' => 'Tanned Italian Leather Belt',
        'category' => 'Accessories',
        'price' => '$90.00',
        'price_num' => 90.0,
        'image' => 'images/prod_leather_belt.jpg',
        'images' => [
            'images/prod_leather_belt.jpg',
            'images/prod_trousers.jpg',
            'images/prod_boots.jpg'
        ],
        'description' => 'A sleek finishing touch. Made from vegetable-tanned full-grain leather, featuring a hand-polished silver buckle. The perfect companion for both denim and suits.',
        'sizes' => ['85', '90', '95', '100'],
        'fabric' => '100% Vegetable-Tanned Italian Harness Leather.',
        'care' => 'Avoid direct water. Polish buckle with microfibre cloth.',
        'date' => '2026-07-01',
    ],
];

// Home page
Route::get('/', function () {
    return view('welcome');
});

// Collection list route
Route::get('/collection', function () use ($products) {
    return view('collection', ['products' => $products]);
});

// Dynamic Product detail route
Route::get('/collection/{slug}', function ($slug) use ($products) {
    $product = collect($products)->firstWhere('slug', $slug);
    if (!$product) {
        abort(404);
    }
    
    // Get related products from the same category or overall fallbacks
    $related = collect($products)
        ->filter(fn($p) => $p['category'] === $product['category'] && $p['slug'] !== $slug)
        ->take(3);
        
    if ($related->count() < 3) {
        $related = $related->merge(
            collect($products)
                ->filter(fn($p) => $p['slug'] !== $slug && $p['category'] !== $product['category'])
                ->take(3 - $related->count())
        );
    }

    return view('detail', [
        'product' => $product,
        'related' => $related
    ]);
});

// Lookbook route
Route::get('/lookbook', function () {
    return view('lookbook');
});

// Contact route
Route::get('/contact', function () {
    return view('contact');
});

// Terms of Service route
Route::get('/terms', function () {
    return view('terms');
});

