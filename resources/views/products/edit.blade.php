<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Modifier le produit</h2>
        <div class="flex items-center justify-between mt-4">

    <a href="{{ route('products.index') }}" class="btn btn-secondary">Retour</a>
</div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('products.update', $product) }}">
                    @csrf @method('PUT')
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
                        <textarea name="description" class="form-input">{{ $product->description }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prix</label>
                        <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catégorie</label>
                        <select name="category_id" class="form-input" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Fournisseur (optionnel)</label>
                        <select name="supplier_id" class="form-input">
                            <option value="">-- Aucun --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ $product->supplier_id == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
