<aside class="w-64 md:min-h-screen dark:bg-gray-800 bg-gray-50" aria-label="Sidebar">
    <div class="overflow-y-auto py-4 px-3 bg-gray-50 rounded dark:bg-gray-800">
        <ul class="space-y-2 ml-3">
            <li class="border-b-2 pb-3">
                <x-admin-nav-link class="flex" :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <div class="w-1/6 flex justify-center">
                        <i class="fa fa-chart-pie flex-shrink-0 fa-lg pb-1 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
                    </div>
                    <span class="w-5/6 flex-1 ml-3 whitespace-nowrap">Dashboard</span>
                </x-admin-nav-link>
            </li>
            <li>
                <x-admin-nav-link class="flex" :href="route('products.index')" :active="request()->routeIs('products.index')">
                    <div class="w-1/6 flex justify-center">
                        <i class="fa fa-cart-shopping flex-shrink-0 fa-lg pb-1 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
                    </div>
                    <span class="w-5/6 flex-1 ml-3 whitespace-nowrap">Products</span>
                </x-admin-nav-link>
            </li>
            <li>
                <x-admin-nav-link class="flexr" :href="route('categories.index')" :active="request()->routeIs('categories.index')">
                    <div class="w-1/6 flex justify-center">
                        <i class=" fa fa-book flex-shrink-0 fa-lg pb-1 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
                    </div>
                    <span class="w-5/6flex-1 ml-3 whitespace-nowrap">Categories</span>
                </x-admin-nav-link>
            </li>
            <li>
                <x-admin-nav-link class="flex" :href="route('users.index')" :active="request()->routeIs('users.index')">
                    <div class="w-1/6 flex justify-center">
                        <i class="fa fa-users flex-shrink-0 fa-lg pb-1 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
                    </div>
                    <span class="w-5/6 flex-1 ml-3 whitespace-nowrap">Users</span>
                </x-admin-nav-link>
            </li>
            <li>
                <x-admin-nav-link class="flex" :href="route('home')" :active="false">
                    <div class="w-1/6 flex justify-center">
                        <i class="fa fa-sign-out flex-shrink-0 fa-lg pb-1 text-gray-500 transition duration-75 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"></i>
                    </div>
                    <span class="w-5/6 flex-1 ml-3 whitespace-nowrap">Exit</span>
                </x-admin-nav-link>
            </li>
        </ul>
    </div>
</aside>


