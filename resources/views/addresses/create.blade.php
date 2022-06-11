<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.create.address') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h1 class="text-xl text-black mb-3">{{__('address.delivery')}}</h1>
                    <div x-data="{open: true}" x-cloak>
                    <form method="POST" action="{{ route('addresses.store') }}">
                    @csrf
                        <!-- Street Name -->
                        <div>
                            <x-label for="street" :value="__('address.street_name')" />

                            <x-input id="street" class="block mt-1 w-full" type="text" name="street" :value="old('street')" required autofocus />
                        </div>
                        <!-- Street Number -->
                        <div class="mt-4">
                            <x-label for="number" :value="__('address.street_number')" />

                            <x-input id="number" class="block mt-1 w-full" type="text" name="number" :value="old('number')" required autofocus /></textarea>
                        </div>
                        <!-- Zip Code -->
                        <div class="mt-4">
                            <x-label for="zip_code" :value="__('address.zip')" />

                            <x-input id="zip_code" class="block mt-1 w-full" type="text" name="zip_code" :value="old('zip_code')" required autofocus /></textarea>
                        </div>
                        <!-- City -->
                        <div class="mt-4">
                            <x-label for="city" :value="__('address.city')" />

                            <x-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')" required autofocus /></textarea>
                        </div>
                        <!-- Country -->
                        <div class="mt-4">
                            <x-label for="country" :value="__('address.country')" />

                            <x-input id="country" class="block mt-1 w-full" type="text" name="country" :value="old('country')" required autofocus /></textarea>
                        </div>

                        <div class="my-8 border-t-2 border-black"></div>

                        <div class="flex justify-between align-baseline">
                            <h1 class="text-xl text-black mb-3">{{__('address.billing')}}</h1>
                            <div class="flex items-baseline">
                                <label for="same_address" class="text-xl text-black mb-3 mr-3">{{__('address.same_address')}}:</label>
                                <x-input id="same_address" type="checkbox" x-on:change="open = ! open"></x-input>
                            </div>
                        </div>
                        <template x-if="open">
                            <div>
                                <!-- Street Name -->
                                <div>
                                    <x-label for="street_b" :value="__('address.street_name')" />

                                    <x-input id="street_b" class="block mt-1 w-full" type="text" name="street_b" :value="old('street_b')" required autofocus />
                                </div>

                                <!-- Street Number -->
                                <div class="mt-4">
                                    <x-label for="number_b" :value="__('address.street_number')" />

                                    <x-input id="number_b" class="block mt-1 w-full" type="text" name="number_b" :value="old('number_b')" required autofocus /></textarea>
                                </div>


                                <!-- Zip Code -->
                                <div class="mt-4">
                                    <x-label for="zip_code_b" :value="__('address.zip')" />

                                    <x-input id="zip_code_b" class="block mt-1 w-full" type="text" name="zip_code_b" :value="old('zip_code_b')" required autofocus /></textarea>
                                </div>

                                <!-- City -->
                                <div class="mt-4">
                                    <x-label for="city_b" :value="__('address.city')" />

                                    <x-input id="city_b" class="block mt-1 w-full" type="text" name="city_b" :value="old('city_b')" required autofocus /></textarea>
                                </div>


                                <!-- Country -->
                                <div class="mt-4">
                                    <x-label for="country_b" :value="__('address.country')" />

                                    <x-input id="country_b" class="block mt-1 w-full" type="text" name="country_b" :value="old('country_b')" required autofocus /></textarea>
                                </div>
                            </div>
                        </template>
                        <input class="hidden" type="text" name="is_same_address" :value="!open" autocomplete="off"/>
                        <div class="flex items-center justify-end mt-4">
                            <x-button class="ml-4">
                                {{ __('buttons.send') }}
                            </x-button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
