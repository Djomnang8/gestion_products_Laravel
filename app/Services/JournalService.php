<?php

namespace App\Services;

use App\Models\Journal;
use Illuminate\Support\Facades\Request;

class JournalService
{
    public static function log($action, $model = null, $details = [])
    {
        Journal::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $model ? get_class($model) : null,
            'details' => json_encode($details),
            'ip_address' => Request::ip(),
        ]);
    }
}
