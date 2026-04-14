<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    protected $fillable = ['user_id', 'action', 'model_type', 'details', 'ip_address'];

    public function user() {
        return $this->belongsTo(User::class);
    }

    // Le verrou de sécurité (Boot Method)
    protected static function boot()
    {
        parent::boot();

        // Empêche toute modification (Update)
        static::updating(function ($model) {
            return false;
        });

        // Empêche toute suppression (Delete)
        static::deleting(function ($model) {
            return false;
        });
    }
}
