<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ajouter un produit</h2>
        <div class="flex items-center justify-between mt-4">

    <a href="{{ route('products.index') }}" class="btn btn-secondary">Retour</a>
</div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('products.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nom</label>
                               <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
           class="form-input @error('name') border-red-500 @enderror" required>
    @error('name')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-input"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prix</label>
                        <input type="number" step="0.01" name="price" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catégorie</label>
                        <select name="category_id" class="form-input" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fournisseur (optionnel)</label>
                        <select name="supplier_id" class="form-input">
                            <option value="">-- Aucun --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-warning">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
