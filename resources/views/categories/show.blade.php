<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.shop') }}
        </h2>
    </x-slot>
    <x-shop-layout>
        <div class="flex flex-auto justify-between">
            <div class="border-b-2 border-black text-4xl font-bold capitalize">{{$category->title}}</div>
        </div>
        <div class="h-full mt-5">
            <div class="md:grid lg:grid-cols-8 md:grid-cols-8 flex flex-col gap-4">
                @if($products->count() > 0)
                @foreach($products as $product)
                    <a href="{{route('products.show', [$product->id])}}" class="md:col-span-2 flex flex-col justify-start bg-white shadow-xl shadow-slate-300/60 hover:scale-95 transition duration-200 min-w-0">
                        <!-- img -->
                        <div>
                            <img class="aspect-video  object-cover object-center" src="{{ Storage::disk('s3')->temporaryUrl($product->getImageUrl(), '+2 minutes') }}" />
                        </div>
                        <!-- text information -->
                        <div class="p-4">
                            <div class="text-base font-medium text-slate-600 pb-2 truncate capitalize">{{$product->name}}</div>
                            <div class="flex justify-between">
                                <h1 class="text-sm tracking-tight font-bold leading-6">{{$product->price}} .-</h1>
                                <form action="{{route('products.add-to-cart', $product->id)}}" method="GET">
                                    <button><i class="fa fa-cart-plus hover:scale-95 hover:text-blue-500 transition duration-200"></i></button>
                                </form>
                            </div>
                        </div>
                    </a>
                @endforeach
                @endif
            </div>
            <div class="mt-6">
                {{$products->links()}}
            </div>
        </div>
    </x-shop-layout>
</x-app-layout>
