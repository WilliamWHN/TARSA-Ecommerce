<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit
        </h2>
    </x-slot>
        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
            @method('patch')
            @csrf
                <input type="hidden" value="{{$product->id}}" name="id" />
            <!-- Product Name -->
            <div>
                <x-label for="name" value="Product Name" />

                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="$product->name" required autofocus />
            </div>

            <!-- Description -->
            <div class="mt-4">
                <x-label for="description" value="Description" />

                <textarea id="description" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="description" required autofocus>{{$product->description}}</textarea>
            </div>


            <!-- Category -->
            <div class="mt-4">
                <x-label for="type" value="Category" />

                <select id="category_id" def class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="category_id" required autofocus>
                    @foreach($categories as $category)
                    <option {{$product->category->title == $category->title ? 'selected' : ''}} value="{{$category->id}}">{{$category->title}}</option>
                    @endforeach
                </select>
            </div>

            <!-- Price -->
            <div class="mt-4">
                <x-label for="stock" value="Stock" />

                <x-input id="stock" class="block mt-1 w-full" type="number" min="1" oninput="this.value = Math.abs(this.value)" name="stock" :value="$product->stock" required />
            </div>

            <!-- Price -->
            <div class="mt-4">
                <x-label for="price" value="Price" />

                <x-input id="price" class="block mt-1 w-full" type="number" min="1" oninput="this.value = Math.abs(this.value)" name="price" :value="$product->price" required />
            </div>


            <div class="flex items-center justify-end mt-4">
                <x-button class="ml-4">
                    Edit
                </x-button>
            </div>
        </form>
        </div>
    </div>
</x-admin-layout>
