@extends("layouts.app")

@section("content")
  <div class="flex mb-4 justify-between">
    <h2 class="text-2xl font-bold">Dashboard</h2>

    <a
      href="{{ route('transactions.create') }}"
      class="px-4 py-2 text-white bg-blue-600 rounded"
    >
      Buat Transaksi
    </a>
  </div>

  <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-5">
    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Kategori</p>
      <h3 class="text-2xl font-bold">{{ $totalCategories }}</h3>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Produk</p>
      <h3 class="text-2xl font-bold">{{ $totalProducts }}</h3>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Pelanggan</p>
      <h3 class="text-2xl font-bold">{{ $totalCustomers }}</h3>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Transaksi</p>
      <h3 class="text-2xl font-bold">{{ $totalTransactions }}</h3>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Pendapatan</p>
      <h3 class="text-xl font-bold">
        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
      </h3>
    </div>
  </div>

  <div class="grid grid-cols-1 gap-4 mb-6 md:grid-cols-4">
    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Transaksi Hari Ini</p>
      <h3 class="text-2xl font-bold">{{ $todayTransactions }}</h3>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Pendapatan Hari Ini</p>
      <h3 class="text-xl font-bold">
        Rp {{ number_format($todayRevenue, 0, ',', '.') }}
      </h3>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Produk Terlaris</p>
      <h3 class="text-xl font-bold">
        {{ $topProduct->product_name ?? '-' }}
      </h3>
      <p class="text-sm text-gray-500">
        Terjual: {{ $topProduct->total_sold ?? 0 }}
      </p>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <p class="text-gray-500">Customer Teraktif</p>
      <h3 class="text-xl font-bold">
        {{ $topCustomer->customer_name ?? '-' }}
      </h3>
      <p class="text-sm text-gray-500">
        {{ $topCustomer->total_transaction ?? 0 }} transaksi
      </p>
    </div>
  </div>

  <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2">
    <div class="p-5 bg-white rounded shadow">
      <h3 class="mb-4 text-xl font-bold">Grafik Penjualan Per Hari</h3>
      <canvas id="dailySalesChart"></canvas>
    </div>

    <div class="p-5 bg-white rounded shadow">
      <h3 class="mb-4 text-xl font-bold">Grafik Produk Terjual</h3>
      <canvas id="productSalesChart"></canvas>
    </div>
  </div>

  <div class="p-5 bg-white rounded shadow">
    <h3 class="mb-4 text-xl font-bold">Transaksi Terbaru</h3>

    <table class="w-full">
      <thead>
        <tr class="border-b">
          <th class="py-2 text-left">Tanggal</th>
          <th class="py-2 text-left">Customer</th>
          <th class="py-2 text-left">Produk</th>
          <th class="py-2 text-left">Qty</th>
          <th class="py-2 text-left">Total</th>
        </tr>
      </thead>

      <tbody>
        @forelse ($latestTransactions as $transaction)
          <tr class="border-b">
            <td class="py-2">
              {{ $transaction->created_at->format('d-m-Y H:i') }}
            </td>
            <td class="py-2">
              {{ $transaction->customer->name }}
            </td>
            <td class="py-2">
              {{ $transaction->product->name }}
            </td>
            <td class="py-2">
              {{ $transaction->qty }}
            </td>
            <td class="py-2">
              Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="py-3 text-center text-gray-500">
              Belum ada transaksi terbaru.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    const dailySalesChart = document.getElementById('dailySalesChart');

    new Chart(dailySalesChart, {
      type: 'line',
      data: {
        labels: @json($dailySales->pluck('date')),
        datasets: [{
          label: 'Pendapatan Per Hari',
          data: @json($dailySales->pluck('total')),
          borderWidth: 2,
          tension: 0.4
        }]
      }
    });

    const productSalesChart = document.getElementById('productSalesChart');

    new Chart(productSalesChart, {
      type: 'bar',
      data: {
        labels: @json($productSales->pluck('product_name')),
        datasets: [{
          label: 'Produk Terjual',
          data: @json($productSales->pluck('total_sold')),
          borderWidth: 1
        }]
      }
    });
  </script>
@endsection