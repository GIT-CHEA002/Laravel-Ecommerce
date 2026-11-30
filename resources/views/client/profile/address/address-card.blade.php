<div class="rounded-md p-4 bg-white dark:bg-slate-800">
  <div class="flex justify-between items-start">
    <div class="flex justify-start items-center">
      <x-heroicon-o-home class="h-6 w-6 border p-1 rounded-sm bg-indigo-50 text-indigo-700 dark:text-indigo-500" />
      <span class="tracking-wide font-semibold text-sm px-2 capitalize">{{$address->address_type}} address</span>
    </div>
    @if ($address->is_default == 1)
      <x-shared.badge-tag class="rounded-sm flex items-center capitalize" textColor="text-indigo-700"
        bgColor="bg-indigo-100">
        <x-heroicon-s-star class="w-3 h-3 me-1" />
        <span>default</span>
      </x-shared.badge-tag>
    @endif
  </div>
  <div class="py-3 border-b">
    {{-- title or user name --}}
    <h1 class="font-bold tracking-wide capitalize">
      {{ auth()->user()->first_name }} -
      {{ auth()->user()->last_name }}
    </h1>
    <p class="text-sm pe-40">
      {{ $address->address_line }}
    </p>
    @if (auth()->user()->phone)
      <p class="py-1 text-sm inline-flex items-center gap-1">
        <x-heroicon-o-phone class="w-3 h-3" />
        (+855)-{{ auth()->user()->phone }}
      </p>
    @endif

  </div>
  <div class="pt-3 flex justify-start items-center gap-1">
    <div class="flex items-center gap-2">
      <x-links.tertiary-link href="{{ route('profile.address.edit', $address) }}">Edit</x-links.tertiary-link>

      <span class="text-gray-400" aria-hidden="true">|</span>

      <div x-data="{isDeleteOpen : false}">
        <button type="button" @click="isDeleteOpen = true" class=" text-sm tracking-wide cursor-pointer transition-all duration-300 hover:text-red-700 dark:hover:text-red-500 hover:scale-105 text-color 
          text-black dark:text-white">
          Remove
        </button>
        <x-shared.confirm-dialog show="isDeleteOpen" title="Restore Product" confirmStyle="bg-red-700 dark:bg-red-500"
          message="Are you sure want to delete this address ? This action can't be undone " method="DELETE"
          action="{{ route('profile.address.destroy', $address) }}" confirmText="Delete" />
      </div>
    </div>
  </div>
</div>