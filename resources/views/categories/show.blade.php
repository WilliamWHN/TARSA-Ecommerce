<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.shop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="md:grid lg:grid-cols-10 md:grid-cols-6 flex flex-col gap-3">
            @foreach($products as $product)
                <!-- card -->
                <a href="{{route('products.show', [$product->id])}}" class="mx-auto md:col-span-2 flex flex-col justify-start bg-white shadow-xl shadow-slate-300/60 hover:scale-95 transition duration-200">
                    <!-- img -->
                    <img class="aspect-video  object-cover object-center" src="https://images.pexels.com/photos/3311574/pexels-photo-3311574.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" />
                    <!-- text information -->
                    <div class="p-4">
                        <small class="text-blue-400 text-xs">{{$product->category->name}}</small>
                        <h1 class="text-2xl font-medium text-slate-600 pb-2">{{$product->name}}</h1>
                        <p class="text-sm tracking-tight font-light text-slate-400 leading-6 text-ellipsis">{{$product->description}}</p>
                    </div>
                </a>
            @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
