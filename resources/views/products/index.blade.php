<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.shop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between flex-col lg:flex-row">
                @foreach($categories as $category)
                    <a href="{{route('categories.show', [$category->id])}}" class="flex text-blue-400 underline mt-2">{{$category->name}}</a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
