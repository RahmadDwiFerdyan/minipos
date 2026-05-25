@extends("layouts.app")
@section("content")
  <h2 class="mb-4 text-2xl font-bold">Laporan Transaksi</h2>
  <form
  method="GET"
  action="{{ route('reports.index') }}"
  class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end bg-white p-4 rounded shadow mb-4"
>

  {{-- FILTER HARI --}}
  <div>
    <label class="block mb-1 font-semibold">Pilih Hari</label>

    <input
      type="date"
      name="filter_date"
      value="{{ request('filter_date') }}"
      class="w-full border rounded px-3 py-2"
    />
  </div>

  {{-- FILTER BULAN --}}
  <div>
    <label class="block mb-1 font-semibold">Pilih Bulan</label>

    <input
      type="month"
      name="filter_month"
      value="{{ request('filter_month') }}"
      class="w-full border rounded px-3 py-2"
    />
  </div>

  {{-- FILTER CUSTOMER --}}
  <div>
    <label class="block mb-1 font-semibold">Customer</label>

    <select
      name="customer_id"
      class="w-full border rounded px-3 py-2"
    >
      <option value="">Semua Customer</option>

      @foreach($customers as $customer)
        <option
          value="{{ $customer->id }}"
          {{ request('customer_id') == $customer->id ? 'selected' : '' }}
        >
          {{ $customer->name }}
        </option>
      @endforeach
    </select>
  </div>

  {{-- FILTER PRODUK --}}
  <div>
    <label class="block mb-1 font-semibold">Produk</label>

    <select
      name="product_id"
      class="w-full border rounded px-3 py-2"
    >
      <option value="">Semua Produk</option>

      @foreach($products as $product)
        <option
          value="{{ $product->id }}"
          {{ request('product_id') == $product->id ? 'selected' : '' }}
        >
          {{ $product->name }}
        </option>
      @endforeach
    </select>
  </div>

  {{-- BUTTON FILTER --}}
  <button class="bg-blue-600 text-white px-4 py-2 rounded">
    Filter
  </button>

  {{-- RESET --}}
  <a
    href="{{ route('reports.index') }}"
    class="text-center border rounded px-4 py-2 text-gray-600"
  >
    Reset
  </a>

</form>
  <div class="p-4 mb-4 bg-white rounded shadow">
    <p class="text-gray-500">Total Pendapatan</p>
    <h3 class="text-2xl font-bold">
      Rp {{
        number_format($totalRevenue, 0, ",", ".")
      }}
    </h3>
  </div>
  <table class="w-full bg-white rounded shadow">
    <thead>
      <tr class="bg-gray-200">
        <th class="p-3 text-left">No</th>
        <th class="p-3 text-left">Tanggal</th>
        <th class="p-3 text-left">Pelanggan</th>
        <th class="p-3 text-left">Produk</th>
        <th class="p-3 text-left">Qty</th>
        <th class="p-3 text-left">Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($transactions as $transaction)
        <tr class="border-b">
          <td class="p-3">{{ $loop->iteration }}</td>
          <td class="p-3">
            {{ $transaction->created_at->format("d-m-Y H:i") }}
          </td>
          <td class="p-3">{{ $transaction->customer->name }}</td>
          <td class="p-3">{{ $transaction->product->name }}</td>
          <td class="p-3">{{ $transaction->qty }}</td>
          <td class="p-3">
            Rp {{
              number_format($transaction->total_price, 0, ",", ".")
            }}
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endsection
