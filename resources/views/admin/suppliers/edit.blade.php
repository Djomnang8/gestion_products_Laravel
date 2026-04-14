<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Modifier le fournisseur</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Nom</label>
                        <input type="text" name="name" value="{{ $supplier->name }}" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" name="email" value="{{ $supplier->email }}" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Téléphone</label>
                        <input type="text" name="phone" value="{{ $supplier->phone }}" class="w-full border border-gray-300 rounded p-2" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Adresse</label>
                        <textarea name="address" class="w-full border border-gray-300 rounded p-2">{{ $supplier->address }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
