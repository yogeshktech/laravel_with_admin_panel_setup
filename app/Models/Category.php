<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'parent_id',
        'categoryname',
        'categoryslug',
        'categoryimage',
        'status',
    ];

    // Is category ka parent (upar wali category)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Is category ke direct children (sirf ek level neeche)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Saare levels ke children ek saath (children ke children ke children ...)
    // Use: Category::whereNull('parent_id')->with('childrenRecursive')->get()
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    /**
     * Saari categories ko tree order me ek flat list bana ke deta hai.
     * Har category pe ->depth set hota hai (0 = main, 1 = sub, 2 = sub-sub ...).
     * Dropdown aur index table dono me yahi use hota hai.
     *
     * $excludeId diya ho to wo category aur uske saare children list me nahi aate
     * (edit ke time category ko khud ke andar ya apne child ke andar daalne se rokne ke liye).
     */
    public static function tree($excludeId = null)
    {
        $all = self::orderBy('categoryname')->get(); // sirf 1 query
        $result = [];

        self::buildTree($all, null, 0, $result, $excludeId);

        return collect($result);
    }

    private static function buildTree($all, $parentId, $depth, &$result, $excludeId)
    {
        foreach ($all->where('parent_id', $parentId) as $category) {
            if ($category->id == $excludeId) {
                continue; // khud ko aur uske poore subtree ko skip karo
            }

            $category->depth = $depth;
            $result[] = $category;

            // Recursion: ab is category ke children dhundo, ek level gehra
            self::buildTree($all, $category->id, $depth + 1, $result, $excludeId);
        }
    }
}
