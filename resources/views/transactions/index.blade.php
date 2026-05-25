@extends("layouts.app")

@section("content")
  <div class="flex mb-4 justify-between">
    <h2 class="text-2xl font-bold">Data Transaksi</h2>
    <a
      href="{{ route("transactions.create") }}"
      class="px-4 py-2 text-white bg-blue-600 rounded"
    >
      Tambah
    </a>
  </div>
  <table class="w-full bg-white rounded shadow">
    <thead>
      <tr class="bg-gray-200">
        <th class="p-3 text-left">No</th>
        <th class="p-3 text-left">Tanggal</th>
        <th class="p-3 text-left">Customer</th>
        <th class="p-3 text-left">Produk</th>
        <th class="p-3 text-left">Qty</th>
        <th class="p-3 text-left">Total Harga</th>
        <th class="p-3 text-left">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($transactions as $transaction)
        <tr class="border-b">
          <td class="p-3">{{ $loop->iteration }}</td>
          <td class="p-3">{{ $transaction->created_at}}</td>
          <td class="p-3">{{ $transaction->customer->name }}</td>
          <td class="p-3">{{ $transaction->product->name }}</td>
          <td class="p-3">{{ $transaction->qty }}</td>
          <td class="p-3">{{ $transaction->total_price }}</td>
          <td class="flex p-3 gap-2">
            <form
              action="{{ route("transactions.destroy", $transaction) }}"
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
