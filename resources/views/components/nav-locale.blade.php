<div class="relative" x-data="{ isOpen: false}" k>
    <button @click="isOpen = !isOpen" @keydown.escape="isOpen = false" class="flex items-center">
        <i class="fa fa-globe ml-2"></i>
    </button>
        <ul x-show="isOpen"
            x-cloak
            @click.away="isOpen = false"
            class="absolute font-normal bg-white shadow overflow-hidden rounded w-48 border mt-2 py-1 right-0 z-20">
            @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                <li>
                    <a class="flex items-center px-3 text-sm py-3 hover:bg-gray-200" rel="alternate" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                        <img class="w-4 mr-2" src="{{asset('images/flags/'.$properties['regional'].'.svg')}}"/>
                        {{ $properties['native'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </ul>
</div>
