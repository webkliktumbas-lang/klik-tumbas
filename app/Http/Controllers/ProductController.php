<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'umkm_id' => 'required|exists:umkms,id',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category' => 'required|in:Makanan,Minuman,Snack',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = $request->only(['umkm_id', 'name', 'description', 'price', 'category']);

    if ($request->hasFile('image')) {
    $file = $request->file('image');
    $filename = time() . '_' . $file->getClientOriginalName();
    $file->move(public_path('umkm_images'), $filename);
    $data['image'] = 'umkm_images/' . $filename;
}


    Product::create($data);

    return back()->with('success', 'Produk berhasil ditambahkan.');
}


   public function update(Request $request, $id)
{
    $request->validate([
        'umkm_id' => 'required|exists:umkms,id',
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category' => 'required|in:Makanan,Minuman,Snack',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $product = Product::findOrFail($id);
    $product->umkm_id = $request->umkm_id;
    $product->name = $request->name;
    $product->description = $request->description;
    $product->price = $request->price;
    $product->category = $request->category;

   if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('umkm_images'), $filename);
        $product->image = 'umkm_images/' . $filename;
    }

    $product->save();

    return redirect()->back()->with('success', 'Produk berhasil diperbarui');
}


public function all() {
    return Umkm::select('id','name','logo')
        ->withAvg('ratings', 'rating')
        ->get()
        ->map(function($item){
            $item->rating = number_format($item->ratings_avg_rating, 1);
            return $item;
        });
}

public function index()
{
    $products = Product::leftJoin('product_ratings', 'products.id', '=', 'product_ratings.product_id')
        ->select(
            'products.id',
            'products.name',
            'products.description',
            'products.image',
            DB::raw('COALESCE(AVG(product_ratings.rating), 0) as rating'),
            DB::raw('COUNT(product_ratings.id) as review_count')
        )
        ->groupBy('products.id', 'products.name', 'products.description', 'products.image')
        ->get();

    return view('produk.index', compact('products'));
}

public function destroy($id)
{
    $product = Product::findOrFail($id);

    if ($product->image) {
        $storagePath = storage_path('app/public/' . $product->image);
        if (file_exists($storagePath)) {
            unlink($storagePath);
        }

        $publicPath = public_path('uploads/' . $product->image);
        if (file_exists($publicPath)) {
            unlink($publicPath);
        }
    }

    $product->delete();

    return redirect()->back()->with('success', 'Produk berhasil dihapus.');
}

public function show($id)
{
    $product = Product::with(['umkm', 'ratings.member'])->findOrFail($id);

    $productAvg = $product->ratings()->avg('rating') ?? 0;

    $userRating = null;
    if (auth('member')->check()) {
        $userRating = $product->ratings()
            ->where('member_id', auth('member')->id())
            ->first();
    }

    return view('produk.profile', compact('product', 'productAvg', 'userRating'));
}

public function storeReview(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'rating'     => 'required|integer|min:1|max:5',
        'comment'    => 'nullable|string|max:1000',
    ]);

    $memberId = auth('member')->id();

   
    \App\Models\ProductRating::updateOrCreate(
        ['product_id' => $request->product_id, 'member_id' => $memberId],
        ['rating' => $request->rating]
    );

    if ($request->filled('comment')) {
        \App\Models\ProductComment::create([
            'product_id' => $request->product_id,
            'member_id'  => $memberId,
            'comment'    => $request->comment,
        ]);
    }

    return response()->json(['message' => 'Rating dan komentar berhasil disimpan']);
}
    

public function storeComment(Request $request, $id)
{
    $request->validate([
        'comment' => 'required|string',
        'rating' => 'nullable|integer|min:1|max:5'
    ]);

    \App\Models\ProductComment::create([
        'product_id' => $id,
        'user_id' => auth('member')->id(),
        'comment' => $request->comment,
        'rating' => $request->rating ?? 0,
    ]);

    return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
}

public function storeRating(Request $request, Product $product)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string|max:500',
    ]);

    $product->ratings()->create([
        'member_id' => auth('member')->id(), 
        'rating' => $request->rating,
        'comment' => $request->comment
    ]);

    return redirect()->back()->with('success', 'Rating dan komentar berhasil ditambahkan.');
}



}
