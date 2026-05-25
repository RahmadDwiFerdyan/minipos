@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Edit Produk</h2>
  <form
    action="{{ route("products.update", $product) }}"
    method="POST"
    class="p-6 bg-white rounded shadow"
  >
    @csrf
    @method("PUT")
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Kategori</label>
      <select
        name="category_id"
        class="w-full px-3 py-2 border rounded"
        required
      >
        <option value="">Pilih Kategori</option>
        @foreach ($categories as $category)
          <option
            value="{{ $category->id }}"
            {{
              $product->category_id == $category->id ? "selected" : ""
            }}
          >
            {{ $category->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nama Produk</label>
      <input
        type="text"
        name="name"
        value="{{ $product->name }}"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Harga</label>
      <input
        type="number"
        name="price"
        value="{{ $product->price }}"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Stok</label>
      <input
        type="number"
        name="stock"
        value="{{ $product->stock }}"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <button class="px-4 py-2 text-white bg-blue-600 rounded">Update</button>
    <a href="{{ route("categories.index") }}" class="ml-2 textgray-600">
      Kembali
    </a>
  </form>
@endsection
