<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">🛍️ Mon Espace Client</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Formulaire de commande --}}
            <div class="bg-white p-6 shadow sm:rounded-lg mb-6">
                <h3 class="text-lg font-bold mb-4">Commander un produit</h3>
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        <div>
                            <label class="form-label">Produit</label>
                            <select name="product_id" class="form-input" required>
                                <option value="">-- Choisir --</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }} ({{ number_format($product->price, 2) }} XAF)</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Quantité</label>
                            <input type="number" name="quantity" value="1" min="1" class="form-input" required>
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Valider la commande</button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Historique des commandes --}}
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="text-lg font-bold mb-4">Mes Commandes</h3>
                @if(auth()->user()->orders->isEmpty())
                    <p class="text-gray-500">Aucune commande passée.</p>
                @else
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>N° Commande</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(auth()->user()->orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ number_format($order->total_amount, 2) }} XAF</td>
                                    <td>
                                        <span class="px-2 py-1 text-xs rounded-full
                                            @if($order->status == 'en_attente') bg-yellow-200 text-yellow-800
                                            @elseif($order->status == 'accepte') bg-blue-200 text-blue-800
                                            @elseif($order->status == 'payé') bg-green-200 text-green-800
                                            @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
