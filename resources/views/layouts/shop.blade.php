<div class="py-12">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 h-full flex">
        <div class="flex w-1/6 flex-col">
            <a href="{{route('shop')}}" class="mb-3 flex text-black underline mt-2 capitalize no-underline hover:scale-105 hover:text-gray-800 transition">{{__('shop.new_products')}}</a>
            <h1 class="font-bold text-lg underline underline-offset-8">{{__('shop.by_category')}}</h1>
            @foreach($categories as $category)
                <a href="{{route('categories.show', [$category->id])}}" class="flex text-black underline mt-2 capitalize no-underline hover:scale-105 hover:text-gray-800 transition">{{$category->title}}</a>
            @endforeach
        </div>
        <div class="flex flex-col w-5/6 p-3 ml-40">
            {{ $slot }}
        </div>
    </div>
</div>
