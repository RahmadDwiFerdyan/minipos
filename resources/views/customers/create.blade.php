@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Tambah Customer</h2>
  <form
    action="{{ route("customers.store") }}"
    method="POST"
    class="p-6 bg-white rounded shadow"
  >
    @csrf
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nama Customer</label>
      <input
        type="text"
        name="name"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nomor Telepon</label>
      <input
        type="text"
        name="phone"
        class="w-full px-3 py-2 border rounded"
        nullable
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Alamat</label>
      <input
        type="text"
        name="address"
        class="w-full px-3 py-2 border rounded"
        nullable
      />
    </div>
    <button class="px-4 py-2 text-white bg-blue-600 rounded">Simpan</button>
    <a href="{{ route("customers.index") }}" class="ml-2 textgray-600">
      Kembali
    </a>
  </form>
@endsection
