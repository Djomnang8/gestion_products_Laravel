<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">📊 Inventaire (Sorties)</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <form method="GET" class="mb-6 flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Mois</label>
                        <select name="month" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }}>
                                    {{ date('F', mktime(0,0,0,$m,1)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Année</label>
                        <select name="year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            @for($y=date('Y')-2; $y<=date('Y'); $y++)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                </form>

                <h3 class="font-bold text-lg mb-2">Commandes acceptées</h3>
                <table class="w-full border-collapse border border-gray-300 mb-6">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 border">N° Commande</th>
                            <th class="p-2 border">Produit</th>
                            <th class="p-2 border">Quantité</th>
                            <th class="p-2 border">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($outgoing as $order)
                            <tr>
                                <td class="p-2 border">#{{ $order->id }}</td>
                                <td class="p-2 border">{{ $order->product->name ?? 'N/A' }}</td>
                                <td class="p-2 border">{{ $order->quantity }}</td>
                                <td class="p-2 border">{{ $order->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-4 text-center text-gray-500">Aucune commande acceptée.</td></tr>
                        @endforelse
                    </tbody>
                </table>

                @if($outgoing->isNotEmpty())
                    <div class="chart-container">
                        <canvas id="inventoryChart" width="400" height="200"></canvas>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($outgoing->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const orders = @json($outgoing);
            const productMap = new Map();
            orders.forEach(order => {
                const name = order.product?.name || 'Inconnu';
                productMap.set(name, (productMap.get(name) || 0) + order.quantity);
            });
            const labels = Array.from(productMap.keys());
            const data = Array.from(productMap.values());

            new Chart(document.getElementById('inventoryChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Quantité vendue',
                        data: data,
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: { beginAtZero: true, title: { display: true, text: 'Quantité' } },
                        x: { title: { display: true, text: 'Produit' } }
                    },
                    plugins: {
                        title: { display: true, text: 'Quantités vendues par produit - {{ $month }}/{{ $year }}' }
                    }
                }
            });
        });
    </script>
    @endif
</x-app-layout>
