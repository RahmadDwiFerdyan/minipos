@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Edit Kategori</h2>
  <form
    action="{{ route("categories.update", $category) }}"
    method="POST"
    class="p-6 bg-white rounded shadow"
  >
    @csrf
    @method("PUT")
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nama Kategori</label>
      <input
        type="text"
        name="name"
        value="{{ $category->name }}"
        class="px-3 py-2 border wfull rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Deskripsi</label>
      <textarea name="description" class="w-full px-3 py-2 border rounded">
{{ $category->description }}</textarea
      >
    </div>
    <button class="px-4 py-2 text-white bg-blue-600 rounded">Update</button>
    <a href="{{ route("categories.index") }}" class="ml-2 textgray-600">
      Kembali
    </a>
  </form>
@endsection
