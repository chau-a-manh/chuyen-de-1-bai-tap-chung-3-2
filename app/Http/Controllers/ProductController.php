<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Yêu cầu mở rộng: Khắc phục N+1 query bằng with()
        $query = Product::with('category');

        // Yêu cầu mở rộng: Tìm kiếm theo tên
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Yêu cầu mở rộng: Sắp xếp theo giá
        if ($request->has('sort')) {
            $sortOrder = $request->sort == 'desc' ? 'desc' : 'asc';
            $query->orderBy('price', $sortOrder);
        } else {
            $query->latest(); // Sắp xếp mới nhất mặc định
        }

        $products = $query->paginate(10); // Phân trang

        // Dành cho phần Dashboard (Tổng số, 5 mới nhất)
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $latestProducts = Product::latest()->take(5)->get();

        return view('products.index', compact('products', 'totalProducts', 'totalCategories', 'latestProducts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/products');
            $data['image'] = basename($path);
        }

        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    // Các hàm edit, update, destroy thực hiện tương tự...
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::delete('public/products/' . $product->image);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Xóa thành công!');
    }
}
