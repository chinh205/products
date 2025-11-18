<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;


class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'parent_id',
        'icon',
        'name',
        'slug',
        'ordinal',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'ordinal' => 'integer',
        'parent_id' => 'integer',
    ];

    protected $appends = ['icon_url'];

    /**
     * Quan hệ với danh mục cha
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Quan hệ với danh mục con
     */
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Lấy tất cả danh mục con (đệ quy)
     */
    public function allChildren()
    {
        return $this->children()->with('allChildren');
    }

    /**
     * Scope: Lấy danh mục đang hoạt động
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Lấy danh mục cha (không có parent_id)
     */
    public function scopeParents($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope: Lấy danh mục con (có parent_id)
     */
    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id');
    }

    /**
     * Scope: Sắp xếp theo ordinal
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('ordinal')->orderBy('name');
    }

    /**
     * Kiểm tra xem có phải là danh mục cha của category khác không
     */
    public function isAncestorOf(Category $category): bool
    {
        $parent = $category->parent;
        if (!$parent) {
            return false;
        }

        if ($parent->id === $this->id) {
            return true;
        }

        return $this->isAncestorOf($parent);
    }

    /**
     * Lấy đường dẫn đầy đủ của danh mục (breadcrumb)
     */
    public function getFullPathAttribute(): string
    {
        $path = [$this->name];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($path, $parent->name);
            $parent = $parent->parent;
        }

        return implode(' > ', $path);
    }

    /**
     * Lấy URL đầy đủ của icon
     */
    public function getIconUrlAttribute(): ?string
    {
        if (!$this->icon) {
            return null;
        }

        // Kiểm tra xem icon đã là full URL chưa
        if (filter_var($this->icon, FILTER_VALIDATE_URL)) {
            return $this->icon;
        }

        // Loại bỏ dấu / ở đầu nếu có
        $iconPath = ltrim($this->icon, '/');

        // Tạo URL từ storage link
        // Format: storage/app/public/uploads/categories/xxx.jpg
        // URL: /storage/uploads/categories/xxx.jpg
        return asset('storage/' . $iconPath);
    }

    /**
     * Quan hệ với sản phẩm (many-to-many)
     */
    public function products()
    {
        return $this->belongsToMany(\App\Models\Admin\Product::class, 'category_product', 'category_id', 'product_id');
    }

    /**
     * Kiểm tra xem danh mục có sản phẩm không
     */
    public function hasProducts(): bool
    {
        return $this->products()->count() > 0;
    }

    /**
     * Kiểm tra xem danh mục có danh mục con không (bao gồm cả đệ quy)
     */
    public function hasChildren(): bool
    {
        return $this->children()->count() > 0;
    }

    /**
     * Kiểm tra xem danh mục có danh mục con đang active không
     */
    public function hasActiveChildren(): bool
    {
        return $this->children()->where('is_active', true)->count() > 0;
    }
}
