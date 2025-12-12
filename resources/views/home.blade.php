@extends("layout/layout")
@section("content")

  <section class="flex flex-col items-center justify-center h-screen gap-6">

    <h1 class="text-4xl font-semibold bg-yellow-300 border border-black px-6 py-3 ">
      Welcome to Inventory System
    </h1>

    <div class="flex gap-4">
      <a href="/products" class="bg-cyan-300 px-6 py-3 border border-black">
        Product List
      </a>

      <a href="/products/add" class="bg-pink-400 px-6 py-3 border border-black">
        Add Product
      </a>
    </div>

  </section>

@endsection