<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ListProduct extends Component
{  
    use WithPagination;

    public $search = '';
    public $category = '';
    public $categories;

    public function mount()
    {
        $this->categories = Category::all();
    }

    public function delete($id)
    {
        Product::find($id)->delete();
        session()->flash('message', 'Товар удалён');
        $this->resetPage();
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->category, fn($q) => $q->where('category_id', $this->category))
            ->paginate(10);

        return view('livewire.product.list-product', compact('products'));
    }
}


