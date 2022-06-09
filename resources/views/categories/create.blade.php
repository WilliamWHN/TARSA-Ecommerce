<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.create') }}
        </h2>
    </x-slot>
        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <!-- Product Name -->
            <div>
                <x-label for="name" :value="__('Product name')" />

                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
            </div>

            <!-- Description -->
            <div class="mt-4">
                <x-label for="description" :value="__('Description')" />

                <textarea id="description" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="description" required autofocus></textarea>
            </div>


            <!-- Category -->
            <div class="mt-4">
                <x-label for="type" :value="__('Category')" />

                <select id="category_id" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="category_id" required autofocus>
                    @foreach($categories as $category)
                    <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
            </div>

            <!-- Price -->
            <div class="mt-4">
                <x-label for="stock" :value="__('Stock disponible')" />

                <x-input id="stock" class="block mt-1 w-full" type="number" min="1" oninput="this.value = Math.abs(this.value)" name="stock" :value="old('Stock')" required />
            </div>

            <!-- Price -->
            <div class="mt-4">
                <x-label for="price" :value="__('Price')" />

                <x-input id="price" class="block mt-1 w-full" type="number" min="1" oninput="this.value = Math.abs(this.value)" name="price" :value="old('price')" required />
            </div>

            <!-- Images -->
            <div class="mt-4 flex items-center justify-center">
                <label class="w-64 flex flex-col items-center px-4 py-6 bg-white text-blue rounded-lg shadow-lg tracking-wide uppercase border border-blue cursor-pointer hover:bg-black hover:text-white">
                    <svg class="w-8 h-8" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M16.88 9.1A4 4 0 0 1 16 17H5a5 5 0 0 1-1-9.9V7a3 3 0 0 1 4.52-2.59A4.98 4.98 0 0 1 17 8c0 .38-.04.74-.12 1.1zM11 11h3l-4-4-4 4h3v3h2v-3z" />
                    </svg>
                    <span class="mt-2 text-base leading-normal">Select images</span>
                    <input id="images" type='file' name="images[]" multiple class="hidden"/>
                </label>
            </div>




            <div class="flex items-center justify-end mt-4">
                <x-button class="ml-4">
                    {{ __('buttons.send') }}
                </x-button>
            </div>
        </form>
        </div>
    </div>
</x-app-layout>
