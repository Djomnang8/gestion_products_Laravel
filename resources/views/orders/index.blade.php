<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">📋 Liste des commandes</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <div class="mb-4 flex justify-end">
                    <div class="flex items-center gap-2 width-500">
                        <input type="text" id="globalSearch" placeholder="🔍 Rechercher (n°, client, montant...)"
                               class="flex-1 border border-gray-300 rounded-md shadow-sm px-4 py-2">
                        <button id="searchBtn" class="btn btn-secondary px-6">Rechercher</button>
                    </div>
                </div>

                <table class="data-table" id="ordersTable">
                    <thead>
                        <tr>
                            <th>N° Commande</th>
                            @if(auth()->user()->hasAnyRole(['admin', 'vendeur']))
                                <th>Client</th>
                            @endif
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Date</th>
                            @if(auth()->user()->hasAnyRole(['admin', 'vendeur']))
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr class="order-row">
                                <td>#{{ $order->id }}</td>
                                @if(auth()->user()->hasAnyRole(['admin', 'vendeur']))
                                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                                @endif
                                <td>{{ number_format($order->total_amount, 2) }} XAF</td>
                                <td>
                                    <span class="px-2 py-1 text-xs rounded-full
                                        @if($order->status == 'en_attente') bg-yellow-200 text-yellow-800
                                        @elseif($order->status == 'accepte') bg-blue-200 text-blue-800
                                        @elseif($order->status == 'payé') bg-green-200 text-green-800
                                        @elseif($order->status == 'rejete') bg-red-200 text-red-800
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                @if(auth()->user()->hasAnyRole(['admin', 'vendeur']))
                                    <td>
                                        <div class="action-group">
                                            @if($order->status == 'en_attente')
                                                <form action="{{ route('orders.accept', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success text-sm">Accepter</button>
                                                </form>
                                                <form action="{{ route('orders.reject', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger text-sm" onclick="return confirm('Rejeter cette commande ?')">Rejeter</button>
                                                </form>
                                            @endif
                                            @if($order->status == 'accepte')
                                                <form action="{{ route('orders.validate', $order) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary text-sm">Valider</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->hasAnyRole(['admin','vendeur']) ? '6' : '4' }}" class="text-center text-gray-500">
                                    Aucune commande trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('globalSearch');
        const searchBtn = document.getElementById('searchBtn');

        function filterOrders() {
            const term = searchInput.value.toLowerCase();
            document.querySelectorAll('.order-row').forEach(row => {
                const rowText = Array.from(row.cells).map(cell => cell.textContent.toLowerCase()).join(' ');
                row.style.display = rowText.includes(term) ? '' : 'none';
            });
        }

        searchInput.addEventListener('keyup', filterOrders);
        searchBtn.addEventListener('click', filterOrders);
    </script>
</x-app-layout>
