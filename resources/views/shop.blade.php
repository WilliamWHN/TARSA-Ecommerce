<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.shop') }}
        </h2>
    </x-slot>
    <x-shop-layout>
        <div class="flex flex-auto justify-between">
            <div class="border-b-2 border-black text-4xl font-bold">{{__('shop.new_products')}}</div>
        </div>
        <div class="h-full mt-5">
            <div class="md:grid lg:grid-cols-8 md:grid-cols-8 flex flex-col gap-4">
                @foreach($products as $product)
                    <a href="{{route('products.show', [$product->id])}}" class="md:col-span-2 flex flex-col justify-start bg-white shadow-xl shadow-slate-300/60 hover:scale-95 transition duration-200 truncate min-w-0">
                        <img class="aspect-video  object-cover object-center" src="{{ Storage::disk('s3')->temporaryUrl($product->getImageUrl(), '+2 minutes') }}" />
                        <!-- text information -->
                        <div class="p-4 flex flex-col">
                            <h1 class="text-base font-medium text-slate-600 pb-2 truncate capitalize">{{$product->name}}</h1>
                            <div class="flex justify-between">
                                <h1 class="text-sm tracking-tight font-bold leading-6">{{$product->price}} .-</h1>
                                <form action="{{route('products.add-to-cart', $product->id)}}" method="GET">
                                    <button><i class="fa fa-cart-plus hover:scale-95 hover:text-blue-500 transition duration-200"></i></button>
                                </form>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </x-shop-layout>
    </div>
</x-app-layout>

<!-- img
<img class="aspect-video  object-cover object-center" src="{{ Storage::disk('s3')->temporaryUrl($product->getImageUrl(), '+2 minutes') }}" />

