<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__('pages.shop')}}
        </h2>
    </x-slot>
    <section class="text-gray-600 body-font overflow-hidden">
        <div class="container px-5 py-24 mx-auto">
            <div class="lg:w-4/5 mx-auto flex flex-wrap">
                <img alt="ecommerce" class="lg:w-1/2 w-full lg:h-auto h-64 object-cover object-center rounded" src="https://dummyimage.com/400x400">
                <div class="lg:w-1/2 w-full lg:pl-10 lg:py-6 mt-6 lg:mt-0">
                    <h2 class="text-sm title-font text-gray-500 tracking-widest">{{$product->category->name}}</h2>
                    <h1 class="text-gray-900 text-3xl title-font font-medium mb-1">{{$product->name}}</h1>
                    <p class="leading-relaxed">{{$product->description}}</p>
                    <div class="flex mt-6 items-center pb-5 border-b-2 border-gray-100 mb-5">

                    </div>
                    <div class="flex">
                        <span class="title-font font-medium text-2xl text-gray-900">{{$product->price}}.-</span>
                        <a href="{{route('products.add-to-cart', $product->id)}}" class="flex ml-auto text-white bg-black border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded">{{ __('buttons.addToCart') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
