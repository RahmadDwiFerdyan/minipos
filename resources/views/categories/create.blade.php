@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Tambah Kategori</h2>
  <form
    action="{{ route("categories.store") }}"
    method="POST"
    class="p-6 bg-white rounded shadow"
  >
    @csrf
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nama Kategori</label>
      <input
        type="text"
        name="name"
        class="w-full px-3 py-2 border rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Deskripsi</label>
      <textarea
        name="description"
        class="w-full px-3 py-2 border rounded"
      ></textarea>
    </div>
    <button class="px-4 py-2 text-white bg-blue-600 rounded">Simpan</button>
    <a href="{{ route("categories.index") }}" class="ml-2 textgray-600">
      Kembali
    </a>
  </form>
@endsection
