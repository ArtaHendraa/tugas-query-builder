@extends("layout/layout")
@section("content")

  <section class="flex flex-col items-center justify-center h-screen">
    <form method="POST" class="flex flex-col max-w-lg w-full gap-y-3">
      @csrf
      @method('PUT')
      <label for="name" class="font-semibold">Product Name</label>
      <input type="text" id="name" name="name" placeholder="Enter Product Name" value="{{ $product->name }}"
        class="border p-4 focus:outline-none" required>

      <label for="category" class="font-semibold">Category</label>
      <input type="text" id="category" name="category" placeholder="Enter Category" value="{{ $product->category }}"
        class="border p-4 focus:outline-none" required>

      <label for="qty" class="font-semibold">Quantity</label>
      <input type="number" id="qty" name="qty" placeholder="Enter Quantity" value="{{ $product->qty }}"
        class="border p-4 focus:outline-none" required>

      <label for="purchase_price" class="font-semibold">Purchase Price</label>
      <input type="number" id="purchase_price" name="purchase_price" placeholder="Enter Purchase Price"
        value="{{ $product->purchase_price }}" class="border p-4 focus:outline-none" required>

      <label for="sell_price" class="font-semibold">Sell Price</label>
      <input type="number" id="sell_price" name="sell_price" placeholder="Enter Sell Price"
        value="{{ $product->sell_price }}" class="border p-4 focus:outline-none" required>

      <button class="p-4 w-full border cursor-pointer bg-black text-white font-semibold text-lg">Save</button>
    </form>
  </section>

@endsection