@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Edit Customer</h2>
  <form
    action="{{ route("customers.update", $customer) }}"
    method="POST"
    class="p-6 bg-white rounded shadow"
  >
    @csrf
    @method("PUT")
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nama Customer</label>
      <input
        type="text"
        name="name"
        value="{{ $customer->name }}"
        class="px-3 py-2 border wfull rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Nomor Telepon</label>
      <input
        type="text"
        name="phone"
        value="{{ $customer->phone }}"
        class="px-3 py-2 border wfull rounded"
        required
      />
    </div>
    <div class="mb-4">
      <label class="block mb-1 font-semibold">Alamat</label>
      <input
        type="text"
        name="address"
        value="{{ $customer->address }}"
        class="px-3 py-2 border wfull rounded"
        required
      />
    </div>
  
    <button class="px-4 py-2 text-white bg-blue-600 rounded">Update</button>
    <a href="{{ route("customers.index") }}" class="ml-2 textgray-600">
      Kembali
    </a>
  </form>
@endsection
