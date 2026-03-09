<?php
// app/Models/MenuItem.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';

    protected $fillable = [
        'categories_id',
        'name',
        'description',
        'price',
        'stock',
        'image_path'
    ];

    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = [
        'formatted_price',
        'stock_status'
    ];

    /**
     * Get the category that owns the menu item.
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id');
    }

    /**
     * Get formatted price with peso sign.
     */
    public function getFormattedPriceAttribute()
    {
        return '₱' . number_format($this->price, 2);
    }

    /**
     * Get stock status with label and class.
     */
    public function getStockStatusAttribute()
    {
        if ($this->stock > 10) {
            return [
                'label' => 'In Stock',
                'class' => 'success',
                'color' => 'green'
            ];
        } elseif ($this->stock > 0) {
            return [
                'label' => 'Low Stock',
                'class' => 'warning',
                'color' => 'yellow'
            ];
        } else {
            return [
                'label' => 'Out of Stock',
                'class' => 'danger',
                'color' => 'red'
            ];
        }
    }

    /**
     * Check if item is in stock.
     */
    public function getIsInStockAttribute()
    {
        return $this->stock > 0;
    }

    /**
     * Check if item is low stock.
     */
    public function getIsLowStockAttribute()
    {
        return $this->stock > 0 && $this->stock <= 10;
    }

    /**
     * Scope a query to search by name.
     */
    public function scopeSearch($query, $term)
    {
        if (empty($term)) {
            return $query;
        }
        
        return $query->where('name', 'LIKE', $term . '%')
                     ->orWhere('name', 'LIKE', '% ' . $term . '%');
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeInCategory($query, $categoryId)
    {
        if (empty($categoryId)) {
            return $query;
        }
        
        return $query->where('categories_id', $categoryId);
    }

    /**
     * Scope a query to only include available items.
     */
    public function scopeAvailable($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Scope a query to only include low stock items.
     */
    public function scopeLowStock($query)
    {
        return $query->where('stock', '>', 0)
                     ->where('stock', '<=', 10);
    }

    /**
     * Scope a query to only include out of stock items.
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    /**
     * Scope a query to order by popularity (most ordered).
     * Note: This requires an orders relationship
     */
    // public function scopePopular($query)
    // {
    //     return $query->withCount('orderItems')
    //                  ->orderBy('order_items_count', 'desc');
    // }

    /**
     * Get the total value of stock on hand.
     */
    public function getStockValueAttribute()
    {
        return $this->price * $this->stock;
    }

    /**
     * Get formatted stock value.
     */
    public function getFormattedStockValueAttribute()
    {
        return '₱' . number_format($this->stock_value, 2);
    }

    /**
     * Get short description (truncated).
     */
    public function getShortDescriptionAttribute($length = 50)
    {
        return strlen($this->description) > $length 
            ? substr($this->description, 0, $length) . '...' 
            : $this->description;
    }

    /**
     * Get image URL or default placeholder.
     */
    public function getImageAttribute()
    {
        return $this->image_path ?? 'https://via.placeholder.com/300x200?text=No+Image';
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Clear cache when menu item is saved/updated/deleted
        static::saved(function () {
            Cache::forget('menu_items_count');
            Cache::forget('low_stock_count');
        });

        static::deleted(function () {
            Cache::forget('menu_items_count');
            Cache::forget('low_stock_count');
        });
    }

    /**
     * Get the count of menu items with caching.
     */
    public static function getCachedCount()
    {
        return Cache::remember('menu_items_count', 3600, function () {
            return self::count();
        });
    }

    /**
     * Get the count of low stock items with caching.
     */
    public static function getCachedLowStockCount()
    {
        return Cache::remember('low_stock_count', 1800, function () {
            return self::lowStock()->count();
        });
    }

    /**
     * Get validation rules.
     */
    public static function getValidationRules($id = null)
    {
        $uniqueRule = $id ? 'unique:menu_items,name,' . $id : 'unique:menu_items';
        
        return [
            'categories_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|' . $uniqueRule,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_path' => 'nullable|url|max:500'
        ];
    }

    /**
     * Get the order items for this menu item.
     */
    // public function orderItems()
    // {
    //     return $this->hasMany(OrderItem::class);
    // }

    /**
     * Get the carts that contain this item.
     */
    // public function carts()
    // {
    //     return $this->belongsToMany(Cart::class, 'cart_items')
    //                 ->withPivot('quantity', 'price')
    //                 ->withTimestamps();
    // }
}