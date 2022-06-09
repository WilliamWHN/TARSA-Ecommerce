<x-admin-layout>
        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf
            <!-- Category Name -->
            <div>
                <x-label for="name" :value="__('Category name')" />

                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
            </div>

            <!-- Description -->
            <div class="mt-4">
                <x-label for="description" :value="__('Description')" />

                <textarea id="description" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="description" required autofocus></textarea>
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button class="ml-4">
                    {{ __('buttons.send') }}
                </x-button>
            </div>
        </form>
        </div>
    </div>
</x-admin-layout>
