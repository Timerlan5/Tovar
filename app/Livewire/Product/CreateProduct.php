<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateProduct extends Component
{   
    use WithFileUploads;

    public $name;
    public $description;
    public $price;
    public $category_id;
    public $category_name;
    public $image;

   
      
    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'category_name' => $this->category_name,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('products', 'public');
        }

        Product::create($data);

        $this->reset();
        session()->flash('message', 'Товар добавлен');
        $this->dispatch('product-created');
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.product.create-product', compact('categories'));
    }
    
}
