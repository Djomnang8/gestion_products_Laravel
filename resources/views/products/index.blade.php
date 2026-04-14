<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">📦 Gestion des Produits</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        + Ajouter un produit
                    </a>
                    <div class="flex items-center gap-2 w-100">
    <input type="text" id="globalSearch" placeholder="🔍 Rechercher (nom, prix, stock...)"
           class="flex-1 border border-gray-300 rounded-md shadow-sm px-4 py-2">
    <button id="searchBtn" class="btn btn-secondary px-6">Rechercher</button>
</div>
                </div>

                <div class="table-container">
                    <table class="data-table" id="productsTable">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prix</th>
                                <th>Stock</th>
                                @if(auth()->user()->hasAnyRole(['admin', 'vendeur']))
                                    <th>Fournisseur</th>
                                @endif
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr class="product-row">
                                    <td class="product-name">{{ $product->name }}</td>
                                    <td class="product-price">{{ number_format($product->price, 2) }} XAF</td>
                                    <td class="product-stock">{{ $product->stock }}</td>
                                    @if(auth()->user()->hasAnyRole(['admin', 'vendeur']))
                                        <td class="product-supplier">{{ $product->supplier->name ?? 'N/A' }}</td>
                                    @endif
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Modifier</a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->hasAnyRole(['admin','vendeur']) ? '5' : '4' }}" class="text-center text-gray-500">
                                        Aucun produit trouvé.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('globalSearch');
        const searchBtn = document.getElementById('searchBtn');

        function filterProducts() {
            const term = searchInput.value.toLowerCase();
            document.querySelectorAll('.product-row').forEach(row => {
                const name = row.querySelector('.product-name')?.textContent.toLowerCase() || '';
                const price = row.querySelector('.product-price')?.textContent.toLowerCase() || '';
                const stock = row.querySelector('.product-stock')?.textContent.toLowerCase() || '';
                const supplier = row.querySelector('.product-supplier')?.textContent.toLowerCase() || '';

                const rowText = name + ' ' + price + ' ' + stock + ' ' + supplier;
                row.style.display = rowText.includes(term) ? '' : 'none';
            });
        }

        // Recherche automatique à la frappe
        searchInput.addEventListener('keyup', filterProducts);
        // Bouton Rechercher (déclenche également le filtrage)
        searchBtn.addEventListener('click', filterProducts);
    </script>
</x-app-layout>
