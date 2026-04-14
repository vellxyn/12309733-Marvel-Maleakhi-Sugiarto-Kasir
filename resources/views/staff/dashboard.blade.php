@extends('layouts.template')

@section('content')
<div>

    <!-- WELCOME MESSAGE -->
    <div class="bg-white rounded-lg shadow p-5 mb-5">
        <h2 class="text-lg font-semibold text-gray-800">
            🎉 Hallo Selamat Datang 🎉
        </h2>
        <p class="text-sm text-gray-600 mt-1">
            Halo, selamat bekerja! Semoga barang jualan hari ini laku semua 🚀
        </p>
    </div>

    <!-- TITLE -->
    <h3 class="text-base font-semibold leading-6 text-gray-900">Beranda</h3>

    <!-- CARD -->
    <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

      <!-- TOTAL PRODUK -->
      <div class="relative overflow-hidden rounded-lg bg-gray-600 px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
        <dt>
          <div class="absolute rounded-md bg-orange-500 p-3">
            <!-- ICON -->
            <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 512 512">
              <path d="M426.247658,366.986259..."></path>
            </svg>
          </div>
          <p class="ml-16 truncate text-sm font-medium text-gray-300">Total Produk</p>
        </dt>

        <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
          <p class="text-2xl font-semibold text-gray-100">{{ $product }}</p>

          <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
            <div class="text-sm">
              <a href="{{ route('staff.product.index') }}" class="font-medium text-yellow-600 hover:text-orange-500">
                View all
              </a>
            </div>
          </div>
        </dd>
      </div>

      <!-- TOTAL PENJUALAN -->
      <div class="relative overflow-hidden rounded-lg bg-gray-600 px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6">
        <dt>
          <div class="absolute rounded-md bg-blue-500 p-3">
            <!-- ICON -->
            <svg class="h-7 w-7 text-white" viewBox="0 0 24 24" fill="none">
              <path d="M6.29977 5H21L19 12H7.37671..." stroke="currentColor" stroke-width="2"/>
            </svg>
          </div>
          <p class="ml-16 truncate text-sm font-medium text-gray-300">Total Penjualan</p>
        </dt>

        <dd class="ml-16 flex items-baseline pb-6 sm:pb-7">
          <p class="text-2xl font-semibold text-gray-100">{{ $sale }}</p>

          <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
            <div class="text-sm">
              <a href="{{ route('staff.sale.index') }}" class="font-medium text-cyan-600 hover:text-green-500">
                View all
              </a>
            </div>
          </div>
        </dd>
      </div>

    </dl>

</div>
@endsection