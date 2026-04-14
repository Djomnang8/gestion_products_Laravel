<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifications pour le vendeur --}}
            @if(auth()->user()->hasRole('vendeur') && isset($pendingOrders) && $pendingOrders->count() > 0)
                <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 mb-6 shadow-md">
                    <p class="text-yellow-700 font-bold">
                        ⚠️ Attention : Vous avez {{ $pendingOrders->count() }} commande(s) en attente de validation !
                    </p>
                    <a href="{{ route('orders.index') }}" class="text-sm underline text-yellow-800">Voir les commandes</a>
                </div>
            @endif

            {{-- Message de connexion --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                {{ __("Vous êtes connecté !") }}
            </div>

            {{-- SECTION CLIENT : Formulaire de commande et historique --}}
            @if(auth()->user()->hasRole('client'))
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
        <option value="{{ $product->id }}">
            {{ $product->name }} - {{ number_format($product->price, 2) }} XAF
            (Stock: {{ $product->stock }})
        </option>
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
            @endif

            {{-- Section de bienvenue et liens pour admin/vendeur (existante) --}}
            @if(!auth()->user()->hasRole('client'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Bienvenue, {{ Auth::user()->name }} !</h3>

                    @if(Auth::user()->roles->isEmpty())
                        <div class="p-4 bg-red-100 text-red-700 rounded">
                            Votre compte est en attente de validation. Aucun rôle ne vous a été attribué.
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @hasanyrole('admin|vendeur')
                            <div class="border p-4 rounded bg-blue-50">
                                <h4 class="font-bold text-blue-700 mb-2">📦 Gestion Stock</h4>
                                <ul class="list-disc pl-5">
                                    <li><a href="{{ route('products.index') }}" class="text-blue-500 hover:underline">Produits</a></li>
                                    <li><a href="{{ route('categories.index') }}" class="text-blue-500 hover:underline">Catégories</a></li>
                                    <li><a href="{{ route('suppliers.index') }}" class="text-blue-500 hover:underline">Fournisseurs</a></li>
                                </ul>
                            </div>
                        @endhasanyrole

                        @role('admin')
                            <div class="border p-4 rounded bg-red-50">
                                <h4 class="font-bold text-red-700 mb-2">📜 Administration</h4>
                                <ul class="list-disc pl-5">
                                    <li><a href="{{ route('admin.journal') }}" class="text-red-500 hover:underline">Consulter le Journal</a></li>
                                    <li><a href="{{ route('vendeur.inventory') }}" class="text-red-500 hover:underline">Inventaire (espace vendeur)</a></li>
                                    <li><a href="{{ route('orders.index') }}" class="text-red-500 hover:underline">Commandes en attente</a></li>
                                </ul>
                            </div>
                        @endrole
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
