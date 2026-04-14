<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use App\Models\Order;

class ReportService {
    public static function updateClientReport($user) {
        // Utiliser la relation directe 'product' (one-to-many)
        $orders = Order::with(['product', 'vendor'])
            ->where('user_id', $user->id)
            ->get();

        $filename = "logins/rapport_client_" . $user->id . ".txt";

        $header = str_pad("Date", 20) . " | " . str_pad("Produit", 30) . " | " . str_pad("Vendeur", 20) . "\n";
        $separator = str_repeat("-", 75) . "\n";

        $content = "RAPPORT D'ACTIVITE - CLIENT : {$user->name} (ID: {$user->id})\n";
        $content .= "Dernière connexion : " . now()->format('d/m/Y H:i:s') . "\n\n";
        $content .= $header . $separator;

        foreach ($orders as $order) {
            $productName = $order->product->name ?? 'N/A';
            $vendorName = $order->vendor->name ?? 'En attente';

            $content .= str_pad($order->created_at->format('d/m/Y H:i'), 20) . " | "
                      . str_pad(substr($productName, 0, 28), 30) . " | "
                      . str_pad($vendorName, 20) . "\n";
        }

        Storage::put($filename, $content);
    }
}
