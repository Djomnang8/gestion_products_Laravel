<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">📁 Catégories</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <div class="mb-4">
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                        + Ajouter une catégorie
                    </a>
                </div>

                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                                <tr>
                                    <td>{{ $cat->name }}</td>
                                    <td>
                                        <div class="action-group">
                                            <a href="{{ route('categories.edit', $cat) }}" class="btn btn-warning">Modifier</a>
                                            <form action="{{ route('categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Supprimer ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="text-center">Aucune catégorie.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
