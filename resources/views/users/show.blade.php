<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.profile') }}
        </h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div x-data="{tab: 'profile'}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex w-full">
                <div class="w-1/4 flex flex-col border-r border-gray-200 pt-6 mb-auto">
                    <div class="flex items-center mt-1 hover:cursor-pointer" :class="{ 'bg-blue-100 border-l-4 border-indigo-400': tab === 'profile'  }" x-on:click.prevent="tab = 'profile'">
                        <i class="fa fa-user p-3 w-1/6"></i>
                        <div class="w-5/6">{{__('pages.profile')}}</div>
                    </div>
                    <div class="flex items-center mt-1 hover:cursor-pointer" :class="{ 'bg-blue-100 border-l-4 border-indigo-400': tab === 'addresses' }" x-on:click.prevent="tab = 'addresses'">
                        <i class="fa fa-address-card p-3 w-1/6"></i>
                        <div class="w-5/6">{{__('address.address')}}</div>
                    </div>
                </div>
                <div class="w-3/4 py-6">
                    <template x-if="tab === 'profile'">
                        <div class="flex px-6 flex-col">
                            <h1 class="text-lg">{{__('pages.profile')}}</h1>
                            <h1 class="text-sm mb-5">La page contenant vos informations</h1>
                            <form method="POST" action="{{ route('users.update', $user->id) }}" class="pb-2 border-b-2 border-gray-200">
                            @method('patch')
                            @csrf
                            <!-- Firstname -->
                                <div>
                                    <x-label for="firstname" :value="__('Firstname')" />

                                    <x-input id="firstname" class="block mt-1 w-full" type="text" name="firstname" :value="$user->firstname" required autofocus />
                                </div>

                                <!-- lastname -->
                                <div class="mt-4">
                                    <x-label for="lastname" :value="__('Lastname')" />

                                    <x-input id="lastname" class="block mt-1 w-full" type="text" name="lastname" :value="$user->lastname" required autofocus />
                                </div>

                                <!-- User Type -->
                                <div class="mt-4">
                                    <x-label for="type" :value="__('Role')" />

                                    <select id="type" class="block mt-1 w-full" name="type" required autofocus>
                                        <option value="particulier" {{$user->type == "particulier" ? 'selected' : ''}}>{{__('auth.particular')}}</option>
                                        <option value="entreprise" {{$user->type == "entreprise" ? 'selected' : ''}}>{{__('auth.entreprise')}}</option>
                                    </select>
                                </div>

                                <!-- Email Address -->
                                <div class="mt-4">
                                    <x-label for="email" :value="__('Email')" />

                                    <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="$user->email" required />
                                </div>

                                <div class="flex items-center justify-end mt-4">
                                    <x-button class="ml-4">
                                        {{ __('buttons.send') }}
                                    </x-button>
                                </div>
                            </form>
                            <div class="flex justify-between mt-6">
                                <h1 class="text-lg">Reset your password</h1>
                                <a href="{{route('users.reset-password', $user->id)}}"><x-button class="ml-4">{{ __('buttons.reset') }}</x-button></a>
                            </div>
                        </div>
                    </template>
                    <template x-if="tab === 'addresses'">
                        @if($user->addresses()->exists())
                        <div x-data="{type: ''}" class="flex flex-col px-6">
                            <div x: class="hover:bg-blue-200 hover:cursor-pointer border border-gray-200 p-3"  x-on:click.prevent="type = 'delivery'">Addresse de livraison</div>
                            <div x-show="type === 'delivery'" class="border border-gray-200">
                                <form action="{{route('addresses.update', $user->getDeliveryAddress()->id)}}" method="POST" class="p-6 flex flex-col">
                                    @method('patch')
                                    @csrf()
                                    <!-- Street Name -->
                                        <div class="flex">
                                            <div class="w-3/4">
                                                <x-label for="street" :value="__('address.street_name')" />

                                                <x-input id="street" class="block mt-1 w-full" type="text" name="street" :value="$user->getDeliveryAddress()->street" required autofocus />
                                            </div>
                                            <!-- Street Number -->
                                            <div class="ml-1 w-1/4">
                                                <x-label for="number" :value="__('address.street_number')" />

                                                <x-input id="number" class="block mt-1 w-full" type="text" name="number" :value="$user->getDeliveryAddress()->number" required autofocus /></textarea>
                                            </div>
                                        </div>
                                        <div class="flex mt-4">
                                            <!-- Zip Code -->
                                            <div class="w-2/4">
                                                <x-label for="zip_code" :value="__('address.zip')" />

                                                <x-input id="zip_code" class="block mt-1 w-full" type="text" name="zip_code" :value="$user->getDeliveryAddress()->zip_code" required autofocus /></textarea>
                                            </div>
                                            <!-- City -->
                                            <div class="w-2/4 ml-1">
                                                <x-label for="city" :value="__('address.city')" />

                                                <x-input id="city" class="block mt-1 w-full" type="text" name="city" :value="$user->getDeliveryAddress()->city" required autofocus /></textarea>
                                            </div>
                                        </div>
                                        <!-- Country -->
                                        <div class="mt-4">
                                            <x-label for="country" :value="__('address.country')" />

                                            <x-input id="country" class="block mt-1 w-full" type="text" name="country" :value="$user->getDeliveryAddress()->country" required autofocus /></textarea>
                                        </div>
                                        <input class="hidden" type="text" name="address_type" :value="type" autocomplete="off"/>
                                        <div class="flex justify-end">
                                            <x-button class="mt-4">
                                                {{ __('buttons.send') }}
                                            </x-button>
                                        </div>
                                </form>
                            </div>
                            <div class="hover:bg-blue-200  hover:cursor-pointer border border-gray-200 p-3"  x-on:click.prevent="type = 'billing'">Addresse de paiement</div>
                            <div x-show="type === 'billing'" class="border border-gray-200">
                                <form action="{{route('addresses.update', $user->getBillingAddress()->id)}}" method="POST" class="p-6 flex flex-col">
                                @method('patch')
                                @csrf()
                                <!-- Street Name -->
                                    <div class="flex">
                                        <div class="w-3/4">
                                            <x-label for="street" :value="__('address.street_name')" />

                                            <x-input id="street" class="block mt-1 w-full" type="text" name="street" :value="$user->getBillingAddress()->street" required autofocus />
                                        </div>
                                        <!-- Street Number -->
                                        <div class="ml-1 w-1/4">
                                            <x-label for="number" :value="__('address.street_number')" />

                                            <x-input id="number" class="block mt-1 w-full" type="text" name="number" :value="$user->getBillingAddress()->number" required autofocus /></textarea>
                                        </div>
                                    </div>
                                    <div class="flex mt-4">
                                        <!-- Zip Code -->
                                        <div class="w-2/4">
                                            <x-label for="zip_code" :value="__('address.zip')" />

                                            <x-input id="zip_code" class="block mt-1 w-full" type="text" name="zip_code" :value="$user->getBillingAddress()->zip_code" required autofocus /></textarea>
                                        </div>
                                        <!-- City -->
                                        <div class="w-2/4 ml-1">
                                            <x-label for="city" :value="__('address.city')" />

                                            <x-input id="city" class="block mt-1 w-full" type="text" name="city" :value="$user->getBillingAddress()->city" required autofocus /></textarea>
                                        </div>
                                    </div>
                                    <!-- Country -->
                                    <div class="mt-4">
                                        <x-label for="country" :value="__('address.country')" />

                                        <x-input id="country" class="block mt-1 w-full" type="text" name="country" :value="$user->getBillingAddress()->country" required autofocus /></textarea>
                                    </div>
                                    <input class="hidden" type="text" name="address_type" :value="type" autocomplete="off"/>
                                    <div class="flex justify-end">
                                        <x-button class="mt-4">
                                            {{ __('buttons.send') }}
                                        </x-button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @else
                        <div class="flex justify-between p-6">
                            <div>
                                {{__('address.inexistant')}}
                            </div>
                            <a href="{{route('addresses.create')}}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150'">
                                {{__('buttons.create_address')}}
                            </a>
                        </div>
                        @endif
                    </template>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
