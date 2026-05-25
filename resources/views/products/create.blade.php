@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Tambah Produk</h2>
  <form
    action="{{ route("products.store") }}"
    method="POST"
    class="p-6 bg-white rounded shadow"
  >
    @csrf
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Kategori</label>
      <select
        name="category_id"
        class="w-full px-3 py-2 border rounded"
        required
      >
        <option value="">Pilih Kategori</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nama Produk</label>
      <input
        type="text"
        name="name"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Harga</label>
      <input
        type="number"
        name="price"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Stok</label>
      <input
        type="number"
        name="stock"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <button class="px-4 py-2 text-white bg-blue-600 rounded">Simpan</button>
    <a href="{{ route("products.index") }}" class="ml-2 textgray-600">
      Kembali
    </a>
  </form>
@endsection
