<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
             {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('product.store') }}">
        @csrf 
         <!-- Name -->
         <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required ="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
             <x-primary-button class="mt-4">
                {{ __('Simpan') }}
            </x-primary-button>
                      </div>
        <!-- Description -->
         <div>
            <x-input-label for="description" :value="__('Description')" />
            <x-text-input id="description" class="block mt-1 w-full" type="text" description="description" :value="old('description')" required ="description" />
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
            <x-primary-button class="mt-4">
                {{ __('Simpan') }}
            </x-primary-button>
                       </div>
         <!-- Price -->
         <div>
            <x-input-label for="price" :value="__('Price')" />
            <x-text-input id="price" class="block mt-1 w-full" type="number" price="price" :value="old('price')" required ="price" />
            <x-input-error :messages="$errors->get('price')" class="mt-2" />
            <x-primary-button class="mt-4">
                {{ __('Simpan') }}
            </x-primary-button>
                       </div>
         <!-- Stock -->
         <div>
            <x-input-label for="stock" :value="__('Stock')" />
            <x-text-input id="stock" class="block mt-1 w-full" type="number" stock="stock" :value="old('stock')" required ="stock" />
            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
            <x-primary-button class="mt-4">
                {{ __('Simpan') }}
            </x-primary-button>
                       </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>