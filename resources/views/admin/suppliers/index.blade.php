<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">🚚 Fournisseurs</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <div class="mb-4">
                    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                        + Ajouter un fournisseur
                    </a>
                </div>

                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Adresse</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suppliers as $sup)
                                <tr>
                                    <td>{{ $sup->name }}</td>
                                    <td>{{ $sup->email }}</td>
                                    <td>{{ $sup->phone }}</td>
                                    <td>{{ $sup->address ?? '—' }}</td>
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('suppliers.edit', $sup) }}" class="btn btn-warning">Modifier</a>
                                            <form action="{{ route('suppliers.destroy', $sup) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Aucun fournisseur.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
