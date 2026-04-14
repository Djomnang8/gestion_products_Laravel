<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory;
    protected $fillable = ['user_id', 'product_id', 'quantity', 'total_amount', 'status', 'vendor_id'];

    public function products() {
    return $this->belongsToMany(Product::class)->withPivot('quantity');
}

public function vendor() {
    // On suppose que le vendeur est l'utilisateur qui a validé la commande
    return $this->belongsTo(User::class, 'vendor_id');
}

public function user() {
    return $this->belongsTo(User::class); // Le client qui a passé la commande
}

// Order.php
public function product() {
    return $this->belongsTo(Product::class);
}
}
