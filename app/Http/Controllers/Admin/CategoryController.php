<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    /**
     * Hiển thị danh sách danh mục
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $query = Category::with(['parent', 'products'])->ordered();

        // Tìm kiếm theo tên
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        // Lọc theo trạng thái
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Lọc theo danh mục cha
        if ($request->filled('parent_id')) {
            if ($request->parent_id === 'null') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }

        $categories = $query->paginate($perPage)->appends($request->all());

        // Lấy tất cả categories cha đang active cho dropdown trong modal
        $allParentCategories = Category::parents()->active()->ordered()->get();
        // Lấy tất cả categories (không paginate) cho JavaScript
        $allCategories = Category::with('parent')->get();

        return view('admin.categories.index', compact('categories', 'perPage', 'allParentCategories', 'allCategories'));
    }

    /**
     * Hiển thị form tạo danh mục
     */
    public function create()
    {
        // Chỉ lấy danh mục cha đang active
        $parentCategories = Category::parents()->active()->ordered()->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    /**
     * Lưu danh mục mới
     */
    public function store(CategoryRequest $request)
    {
        // Kiểm tra nếu là danh mục con, parent phải đang active
        if ($request->parent_id) {
            $parent = Category::find($request->parent_id);
            if (!$parent) {
                $errorMessage = 'Danh mục cha không tồn tại.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['parent_id' => [$errorMessage]]
                    ], 422);
                }
                return back()->withErrors(['parent_id' => $errorMessage])->withInput();
            }

            if (!$parent->is_active) {
                $errorMessage = 'Không thể tạo danh mục con cho danh mục cha đang bị ẩn.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['parent_id' => [$errorMessage]]
                    ], 422);
                }
                return back()->withErrors(['parent_id' => $errorMessage])->withInput();
            }
        }

        // Tạo slug unique
        $slug = $this->generateUniqueSlug($request->name);

        // Xử lý upload icon
        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('uploads/categories', 'public');
        }

        Category::create([
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'slug' => $slug,
            'icon' => $iconPath,
            'ordinal' => $request->ordinal ?? 0,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        // Trả về JSON nếu là AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Danh mục đã được tạo thành công.'
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Danh mục đã được tạo thành công.');
    }

    /**
     * Hiển thị chi tiết danh mục
     */
    public function show(Category $category)
    {
        $category->load(['parent', 'children']);
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Hiển thị form chỉnh sửa danh mục
     */
    public function edit(Category $category)
    {
        // Loại trừ chính nó và các danh mục con để tránh vòng lặp
        $excludeIds = $this->getExcludedIds($category);

        // Chỉ lấy danh mục cha đang active và loại trừ chính nó và các con
        $parentCategories = Category::parents()
            ->active()
            ->whereNotIn('id', $excludeIds)
            ->ordered()
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Cập nhật danh mục
     */
    public function update(CategoryRequest $request, Category $category)
    {
        // Kiểm tra không cho phép chọn chính nó làm parent
        if ($request->parent_id == $category->id) {
            $errorMessage = 'Không thể chọn chính danh mục này làm danh mục cha.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['parent_id' => [$errorMessage]]
                ], 422);
            }
            return back()->withErrors(['parent_id' => $errorMessage])->withInput();
        }

        // Kiểm tra vòng lặp parent (không cho phép chọn danh mục con làm parent)
        if ($request->parent_id && $request->parent_id != $category->parent_id) {
            $newParent = Category::find($request->parent_id);
            if (!$newParent) {
                $errorMessage = 'Danh mục cha không tồn tại.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['parent_id' => [$errorMessage]]
                    ], 422);
                }
                return back()->withErrors(['parent_id' => $errorMessage])->withInput();
            }

            // Kiểm tra vòng lặp: không cho phép chọn danh mục con làm parent
            if ($category->isAncestorOf($newParent)) {
                $errorMessage = 'Không thể chọn danh mục con làm danh mục cha (tạo vòng lặp).';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['parent_id' => [$errorMessage]]
                    ], 422);
                }
                return back()->withErrors(['parent_id' => $errorMessage])->withInput();
            }

            // Kiểm tra nếu chọn parent mới, parent phải đang active
            if (!$newParent->is_active) {
                $errorMessage = 'Không thể chọn danh mục cha đang bị ẩn.';
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'errors' => ['parent_id' => [$errorMessage]]
                    ], 422);
                }
                return back()->withErrors(['parent_id' => $errorMessage])->withInput();
            }
        }

        // Kiểm tra: Nếu ẩn danh mục cha, không được có danh mục con đang active
        $isActive = $request->has('is_active') ? true : false;
        if (!$isActive && $category->is_active && $category->hasActiveChildren()) {
            $errorMessage = 'Không thể ẩn danh mục cha khi có danh mục con đang hiển thị. Vui lòng ẩn các danh mục con trước.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['is_active' => [$errorMessage]]
                ], 422);
            }
            return back()->withErrors(['is_active' => $errorMessage])->withInput();
        }

        // Tạo slug unique nếu tên thay đổi
        $slug = $category->slug;
        if ($request->name !== $category->name) {
            $slug = $this->generateUniqueSlug($request->name, $category->id);
        }

        // Xử lý upload icon mới
        $iconPath = $category->icon; // Giữ nguyên icon cũ nếu không upload mới
        if ($request->hasFile('icon')) {
            // Xóa icon cũ nếu có
            if ($category->icon && Storage::disk('public')->exists($category->icon)) {
                Storage::disk('public')->delete($category->icon);
            }
            // Upload icon mới
            $iconPath = $request->file('icon')->store('uploads/categories', 'public');
        }

        $category->update([
            'parent_id' => $request->parent_id,
            'name' => $request->name,
            'slug' => $slug,
            'icon' => $iconPath,
            'ordinal' => $request->ordinal ?? $category->ordinal,
            'is_active' => $isActive,
        ]);

        // Trả về JSON nếu là AJAX request
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Danh mục đã được cập nhật thành công.'
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Danh mục đã được cập nhật thành công.');
    }

    /**
     * Toggle trạng thái active của danh mục
     */
    public function toggle(Category $category)
    {
        // Nếu đang muốn tắt (từ active -> inactive) và có danh mục con đang active, không cho tắt
        if ($category->is_active && $category->hasActiveChildren()) {
            $errorMessage = 'Không thể ẩn danh mục cha khi có danh mục con đang hiển thị. Vui lòng ẩn các danh mục con trước.';

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 422);
            }

            return back()->with('error', $errorMessage);
        }

        // Toggle trạng thái
        $category->is_active = !$category->is_active;
        $category->save();

        $message = $category->is_active ? 'Danh mục đã được hiển thị.' : 'Danh mục đã được ẩn.';

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'is_active' => $category->is_active
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Xóa danh mục (soft delete)
     */
    public function destroy(Category $category)
    {
        // Kiểm tra xem có danh mục con không
        if ($category->hasChildren()) {
            $errorMessage = 'Không thể xóa danh mục có danh mục con. Vui lòng xóa hoặc di chuyển danh mục con trước.';

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 422);
            }

            return redirect()->route('admin.categories.index')
                ->with('error', $errorMessage);
        }

        // Kiểm tra xem có sản phẩm không
        if ($category->hasProducts()) {
            $errorMessage = 'Không thể xóa danh mục có sản phẩm. Vui lòng xóa hoặc di chuyển sản phẩm trước.';

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 422);
            }

            return redirect()->route('admin.categories.index')
                ->with('error', $errorMessage);
        }

        // Xóa icon nếu có
        if ($category->icon && Storage::disk('public')->exists($category->icon)) {
            Storage::disk('public')->delete($category->icon);
        }

        $category->delete();

        $successMessage = 'Danh mục đã được xóa thành công.';

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', $successMessage);
    }

    /**
     * Tạo slug unique
     */
    protected function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (Category::where('slug', $slug)
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Lấy danh sách ID cần loại trừ (chính nó và tất cả danh mục con)
     */
    protected function getExcludedIds(Category $category): array
    {
        $ids = [$category->id];

        // Lấy tất cả ID con đệ quy
        $this->getChildrenIds($category, $ids);

        return $ids;
    }

    /**
     * Lấy tất cả ID con đệ quy
     */
    protected function getChildrenIds(Category $category, array &$ids): void
    {
        $children = Category::where('parent_id', $category->id)->get();

        foreach ($children as $child) {
            $ids[] = $child->id;
            $this->getChildrenIds($child, $ids);
        }
    }
}
