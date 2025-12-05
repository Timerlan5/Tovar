<div>
    <h2 class="text-2xl font-bold mb-4">Добавить товар</h2>

    <form wire:submit="save" class="space-y-4">
        <input wire:model="name" placeholder="Название" class="w-full border p-2 ">
        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

        <textarea wire:model="description" placeholder="Описание" class="w-full border p-2 "></textarea>

        <input wire:model="price" type="number" step="0.01" placeholder="Цена" class="w-full border p-2 ">
        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

        <select wire:model="category_id" class="w-full border p-2 ">
            <option value="">Выберите категорию</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

        <input type="file" wire:model="image" class="w-full">
        @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

        <button type="submit" class="bg-gray-600 text-white px-4 py-2 ">Создать</button>
    </form>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-3  mt-4">
            {{ session('message') }}
        </div>
    @endif
</div>
