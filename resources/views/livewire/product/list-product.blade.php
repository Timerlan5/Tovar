<div>
    <h2 class="text-2xl font-bold mb-4">Товары</h2>

   
    <div class="flex gap-4 mb-6">
        <input wire:model.live="search" placeholder="Поиск по названию..." class="border p-2  flex-1">
        <select wire:model.live="category" class="border p-2 ">
            <option value="">Все категории</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <table class="min-w-full bg-white border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-3">ID</th>
                <th class="p-3">Название</th>
                <th class="p-3">Описание</th>
                <th class="p-3">Цена</th>
                <th class="p-3">Категория</th>
                <th class="p-3">Изображение</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr class="border-t" wire:key="{{$product->id}}">
                    <td class="p-3">{{ $product->id }}</td>
                    <td class="p-3">{{ $product->name }}</td>
                    <td class="p-3">{{ $product->description }}</td>
                    <td class="p-3">{{ $product->price}} ₽</td>
                    <td class="p-3">{{ $product->category->name }}</td>
               
                    <td class="p-3">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 object-cover ">
                        @endif
                    </td>
                    <td class="p-3 space-x-2">
                        <a href="#" class="text-blue-600">Изменить</a>
                        <button wire:click="delete({{ $product->id }})" class="text-red-600" >Удалить</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
