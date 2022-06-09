<div class="mt-4">
    <div class="mt-6">
        <div>
            <input wire:model.debounce.300ms="search" class="form-control" type="text" placeholder="Search...">
        </div>
        <div class="my-6 overflow-hidden bg-white shadow">
            <table class="table-fixed w-full text-left border-collapse">
                <thead class="border-b">
                <tr class="bg-gray-50 dark:bg-gray-800 dark:text-gray-100">
                    <th wire:click="sortBy('firstname')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Category
                        @include('components.sort-icon', ['field' => 'firstname'])
                    </th>
                    <th wire:click="sortBy('lastname')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Description
                        @include('components.sort-icon', ['field' => 'lastname'])
                    </th>
                    <th wire:click="sortBy('email')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Description
                        @include('components.sort-icon', ['field' => 'email'])
                    </th>
                    <th wire:click="sortBy('type')" class="px-5 py-3 text-sm font-medium uppercase hover:cursor-pointer">
                        Description
                        @include('components.sort-icon', ['field' => 'type'])
                    </th>
                    <th class="px-5 py-3 text-sm font-medium uppercase"></th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr class="hover:bg-gray-200">
                        <td class="px-6 py-4 text-lg text-gray-700 border-b">{{$user->firstname}}</td>
                        <td class="px-6 py-4 text-gray-500 border-b truncate">{{$user->lastname}}</td>
                        <td class="px-6 py-4 text-gray-500 border-b truncate">{{$user->email}}</td>
                        <td class="px-6 py-4 text-gray-500 border-b truncate">{{$user->type}}</td>
                        <form action="{{route('users.destroy', $user->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <td class="px-6 py-4 text-gray-500 border-b"><button><i class="fa fa-trash-can text-red-600"></i></button></td>
                        </form>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div>
            <p>

                {{$users->links()}}
            </p>
        </div>
    </div>
</div>


