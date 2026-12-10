<?php

namespace App\Models;

use App\Traits\Upload;
use App\Traits\HasLocalizedCatalogName;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, HasLocalizedCatalogName, SoftDeletes, Upload;

    protected $guarded = ['id'];

    protected static function booted()
    {
        // The header menu caches the category list; drop it whenever categories change.
        $forget = fn() => \Cache::forget('cat_data');
        static::saved($forget);
        static::deleted($forget);
        static::restored($forget);
    }

    /**
     * Overwrite the stored (queue-maintained, possibly stale) active_children
     * with the number of products that are actually visible on the storefront:
     * status = 1 and at least one active service.
     */
    public static function withLiveCounts($categories)
    {
        $counts = [
            'card' => Card::where('status', 1)->whereHas('activeServices')
                ->selectRaw('category_id, COUNT(*) as c')->groupBy('category_id')->pluck('c', 'category_id'),
            'top_up' => TopUp::where('status', 1)->whereHas('activeServices')
                ->selectRaw('category_id, COUNT(*) as c')->groupBy('category_id')->pluck('c', 'category_id'),
        ];
        foreach ($categories as $category) {
            $category->active_children = (int)($counts[$category->type][$category->id] ?? 0);
        }
        return $categories;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeSort($query)
    {
        return $query->orderBy('sort_by', 'ASC');
    }

}
