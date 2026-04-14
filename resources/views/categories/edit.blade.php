<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Modifier la catégorie</h2>
        <div class="flex items-center justify-between mt-4">

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Retour</a>
</div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('categories.update', $category) }}">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Nom</label>
                               <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
           class="form-input @error('name') border-red-500 @enderror" required>
    @error('name')
        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
                    </div>
                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
