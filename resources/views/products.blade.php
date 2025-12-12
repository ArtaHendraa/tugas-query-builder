@extends("layout/layout")
@section("content")

  <section class="p-6">
    <h3 class="font-bold text-2xl mb-6 bg-yellow-300 border p-5 text-center">
      Product Lists
    </h3>

    <a href="products/add"
      class="bg-pink-400 p-4 w-full border border-black inline-block text-center font-semibold text-lg">
      Add Products
    </a>

    <table class="w-full border bg-white mt-6">
      <thead class="bg-cyan-300">
        <tr>
          <th class="border p-3">No</th>
          <th class="border p-3">Name</th>
          <th class="border p-3">Category</th>
          <th class="border p-3">Qty</th>
          <th class="border p-3">Purchase Price</th>
          <th class="border p-3">Sell Price</th>
          <th class="border p-3">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $index => $product)
          <tr>
            <td class="border p-3 text-center">{{ $index + 1 }}</td>
            <td class="border p-3 capitalize">{{ $product->name }}</td>
            <td class="border p-3 text-center capitalize">{{ $product->category }}</td>
            <td class="border p-3 text-center">{{ $product->qty }}</td>
            <td class="border p-3">Rp.{{ number_format($product->purchase_price) }}</td>
            <td class="border p-3">Rp.{{ number_format($product->sell_price) }}</td>
            <td class="border p-3 text-center">
              <div class="flex justify-center gap-2">
                <a href="{{ route('product.edit', $product->id) }}"
                  class="bg-yellow-300 px-3 py-2 border border-black w-full">
                  Update
                </a>

                <a href="{{ route('product.delete', $product->id) }}"
                  class="bg-red-400 px-3 py-2 border border-black w-full">
                  Delete
                </a>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

  </section>

@endsection