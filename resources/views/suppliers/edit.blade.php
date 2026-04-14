<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Modifier le fournisseur</h2>
        <div class="flex items-center justify-between mt-4">

    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Retour</a>
</div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Nom</label>
                        <input type="text" name="name" value="{{ $supplier->name }}" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $supplier->email }}" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="phone" value="{{ $supplier->phone }}" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adresse</label>
                        <textarea name="address" class="form-input">{{ $supplier->address }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
