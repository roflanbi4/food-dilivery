<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'sort_order',
    ];

    public function dishes()
    {
        return $this->hasMany(Dish::class, 'category_id', 'category_id');
    }
}
