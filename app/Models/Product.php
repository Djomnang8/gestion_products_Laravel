<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;
    public function category() {
    return $this->belongsTo(Category::class);
}

public function supplier() {
    return $this->belongsTo(Supplier::class);
}

protected $fillable = ['name', 'description', 'price', 'stock', 'category_id', 'supplier_id'];
}
