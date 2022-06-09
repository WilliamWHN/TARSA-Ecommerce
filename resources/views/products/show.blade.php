<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{__('pages.shop')}}
        </h2>
    </x-slot>
    <div class="flex flex-col justify-between">
        <div class="container px-5 py-24 flex mx-auto">
            <div class="lg:w-4/5 mx-auto flex flex-wrap">
                <div class="flex items-center flex-col">
                    <img id="currentImage" alt="ecommerce" class="lg:w-1/2 w-full lg:h-auto h-64 object-cover object-center rounded" src="{{ Storage::disk('s3')->temporaryUrl($product->images->first()->url, '+2 minutes') }}">
                    <div id="thumbnails" class="flex mt-6 items-center gap-3 flex-start grid grid-cols-6 xs:grid-cols-2">
                        @if($product->images->count() > 1)
                        @foreach($product->images as $key => $image)
                            <img alt="ecommerce" class="h-16 w-16 object-cover object-center rounded hover:cursor-pointer hover:scale-105 transition duration-200" src="{{ Storage::disk('s3')->temporaryUrl($image->url, '+10 minutes') }}">
                        @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="lg:w-1/2 w-full lg:pl-10 lg:py-6 mt-6 lg:mt-0">
                <h1 class="text-gray-900 text-3xl title-font font-medium mb-1 capitalize">{{$product->name}}</h1>
                <a href="{{route('categories.show', $product->category_id)}}" class="text-sm title-font text-gray-500 tracking-widest capitalize">{{$product->category->title}}</a>
                <p class="leading-relaxed">{{$product->description}}</p>
                <div class="flex mt-6 items-center pb-5 border-b-2 border-gray-100 mb-5">

                </div>
                <div class="flex">
                    <span class="title-font font-medium text-2xl text-gray-900">{{$product->price}}.-</span>
                    <a href="{{route('products.add-to-cart', $product->id)}}" class="flex ml-auto text-white bg-black border-0 py-2 px-6 focus:outline-none hover:bg-indigo-600 rounded">{{ __('buttons.addToCart') }}</a>
                </div>
            </div>
        </div>
        <div class="px-96 py-12 flex flex-col mx-auto bg-gray-100">
            <h1 class="text-2xl text-black mb-6">You might also like...</h1>
            <div class="md:grid lg:grid-cols-8 md:grid-cols-8 flex flex-col gap-16">
                @foreach($products as $product)
                    <a href="{{route('products.show', [$product->id])}}" class="mx-auto md:col-span-2 flex flex-col justify-start bg-white shadow-xl shadow-slate-300/60 hover:scale-95 transition duration-200">
                        <!-- img -->
                        <img class="aspect-video  object-cover object-center" src="{{ Storage::disk('s3')->temporaryUrl($product->images()->first()->url, '+2 minutes') }}" />
                        <!-- text information -->
                        <div class="p-4">
                            <div class="text-lg font-medium text-slate-600 pb-2 capitalize">{{$product->name}}</div>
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
    </div>
</x-app-layout>
<script>
    $(function() {
        const currentImage = document.querySelector('#currentImage');
        const images = document.querySelectorAll('#thumbnails');
        images.forEach((element) => element.addEventListener('click', thumbnailClick));

        function thumbnailClick(e) {
            currentImage.src = e.target.src
        }
    });
</script>
