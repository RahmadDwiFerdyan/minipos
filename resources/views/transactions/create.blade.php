@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Tambah Transaksi</h2>
  <form
    action="{{ route("transactions.store") }}"
    method="POST"
    class="p-6 bg-white rounded shadow"
  >
    @csrf
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Pelanggan</label>
      <select
        name="customer_id"
        class="w-full px-3 py-2 border rounded"
        required
      >
        <option value="">Pilih Pelanggan</option>
        @foreach ($customers as $customer)
          <option value="{{ $customer->id }}">{{ $customer->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Produk</label>
      <select
        name="product_id"
        class="w-full px-3 py-2 border rounded"
        required
      >
        <option value="">Pilih Produk</option>
        @foreach ($products as $product)
          <option value="{{ $product->id }}">
            {{ $product->name }} - Rp
            {{
              number_format(
                $product->price,
                0,
                ",",
                ".",
              )
            }} - Stok:
            {{ $product->stock }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Jumlah</label>
      <input
        type="number"
        name="qty"
        class="w-full px-3 py-2 border rounded"
        min="1"
        required
      />
    </div>
    <button class="px-4 py-2 text-white bg-blue-600 rounded">Simpan</button>
    <a href="{{ route("transactions.index") }}" class="ml-2 textgray-600">
      Kembali
    </a>
  </form>
@endsection
