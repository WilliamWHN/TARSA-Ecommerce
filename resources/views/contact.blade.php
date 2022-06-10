<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('pages.contact') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div x-data="{tab: 'profile'}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex w-full">
                <div class="w-1/4 flex flex-col border-r border-gray-200 pt-6 mb-auto">
                    <div class="p-6 flex flex-col gap-6">
                        <div class="text-lg font-semibold">{{__('contact.information')}}</div>
                        <div class="text-left">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent vel suscipit sapien.
                        </div>
                        <div><i class="fa fa-phone mr-6"></i>+41 (00) 000-0000</div>
                        <div><i class="fa fa-envelope mr-6"></i><a href="mailto:support@sarsa.ch">support@sarsa.ch</a></div>
                    </div>
                </div>
                <div class="w-3/4 py-6">
                    <form action="#" method="POST" class="p-6 flex flex-col">
                    @csrf()
                        <div class="text-lg font-semibold mb-6">{{__('contact.contact')}}</div>
                        <div class="flex">
                            <!-- Firstname -->
                            <div class="w-2/4">
                                <x-label for="firstname" :value="__('contact.firstname')" />

                                <x-input id="firstname" class="block mt-1 w-full" type="text" name="firstname" :value="old('firstname')" required autofocus />
                            </div>
                            <!-- Lastname -->
                            <div class="ml-1 w-2/4">
                                <x-label for="lastname" :value="__('contact.lastname')" />

                                <x-input id="lastname" class="block mt-1 w-full" type="text" name="lastname" :value="old('lastname')" required autofocus /></textarea>
                            </div>
                        </div>
                        <div class="flex mt-4">
                            <!-- Email -->
                            <div class="w-2/4">
                                <x-label for="email" :value="__('contact.email')" />

                                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus /></textarea>
                            </div>
                            <!-- Phone Number -->
                            <div class="w-2/4 ml-1">
                                <x-label for="phone_number" :value="__('contact.phone_number')" />

                                <x-input id="phone_number" class="block mt-1 w-full" type="number" name="phone_number" :value="old('phone_number')" required autofocus /></textarea>
                            </div>
                        </div>
                        <!-- Subject -->
                        <div class="mt-4">
                            <x-label for="subject" :value="__('contact.subject')" />

                            <x-input id="subject" class="block mt-1 w-full" type="text" name="subject" :value="old('subject')" required autofocus /></textarea>
                        </div>

                        <!-- Message -->
                        <div class="mt-4">
                            <x-label for="message" :value="__('contact.message')" />

                            <textarea maxlength="500" id="message" class="block h-48 mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="message" required autofocus></textarea>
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
        </div>
    </div>
</x-app-layout>
