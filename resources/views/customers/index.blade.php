@extends("layouts.app")

@section("content")
  <div class="flex mb-4 justify-between">
    <h2 class="text-2xl font-bold">Data Customer</h2>
    <a
      href="{{ route("customers.create") }}"
      class="px-4 py-2 text-white bg-blue-600 rounded"
    >
      Tambah
    </a>
  </div>
  <table class="w-full bg-white rounded shadow">
    <thead>
      <tr class="bg-gray-200">
        <th class="p-3 text-left">No</th>
        <th class="p-3 text-left">Nama</th>
        <th class="p-3 text-left">No. Telepon</th>
        <th class="p-3 text-left">Alamat</th>
        <th class="p-3 text-left">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($customers as $customer)
        <tr class="border-b">
          <td class="p-3">{{ $loop->iteration }}</td>
          <td class="p-3">{{ $customer->name }}</td>
          <td class="p-3">{{ $customer->phone }}</td>
          <td class="p-3">{{ $customer->address }}</td>
          <td class="flex p-3 gap-2">
            <a
              href="{{ route("customers.edit", $customer) }}"
              class="px-3 py-1 text-white bg-yellow-500 rounded"
            >
              Edit
            </a>
            <form
              action="{{ route("customers.destroy", $customer) }}"
              method="POST"
            >
              @csrf
              @method("DELETE")
              <button
                class="px-3 py-1 text-white bg-red-600 rounded"
                onclick="return confirm('Hapus data?')"
              >
                Hapus
              </button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
