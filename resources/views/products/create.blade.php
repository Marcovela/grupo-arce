<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Registrar producto') }}
            </h2>

            <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                {{ __('Volver a productos') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <form method="POST" action="{{ route('products.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="nombre" :value="__('Nombre')" />
                        <x-text-input
                            id="nombre"
                            name="nombre"
                            type="text"
                            class="mt-1 block w-full"
                            :value="old('nombre')"
                            required
                            autofocus
                            autocomplete="off"
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
                    </div>

                    <div>
                        <x-input-label for="descripcion" :value="__('Descripción')" />
                        <textarea
                            id="descripcion"
                            name="descripcion"
                            rows="4"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        >{{ old('descripcion') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('descripcion')" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="stock" :value="__('Stock')" />
                            <x-text-input
                                id="stock"
                                name="stock"
                                type="number"
                                step="0.01"
                                min="0"
                                class="mt-1 block w-full"
                                :value="old('stock')"
                                required
                            />
                            <p class="mt-1 text-xs text-gray-500">
                                {{ __('Usa decimales para metros (ej: 12.50)') }}
                            </p>
                            <x-input-error class="mt-2" :messages="$errors->get('stock')" />
                        </div>

                        <div>
                            <x-input-label for="tipo_unidad" :value="__('Tipo de Unidad')" />
                            <select
                                id="tipo_unidad"
                                name="tipo_unidad"
                                required
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            >
                                <option value="" disabled {{ old('tipo_unidad') ? '' : 'selected' }}>
                                    {{ __('Selecciona una opción') }}
                                </option>
                                <option value="metros" {{ old('tipo_unidad') === 'metros' ? 'selected' : '' }}>
                                    {{ __('Metros') }}
                                </option>
                                <option value="unidades" {{ old('tipo_unidad') === 'unidades' ? 'selected' : '' }}>
                                    {{ __('Unidades') }}
                                </option>
                                <option value="rollos" {{ old('tipo_unidad') === 'rollos' ? 'selected' : '' }}>
                                    {{ __('Rollos') }}
                                </option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('tipo_unidad')" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="precio" :value="__('Precio')" />
                        <x-text-input
                            id="precio"
                            name="precio"
                            type="number"
                            step="0.01"
                            min="0"
                            class="mt-1 block w-full"
                            :value="old('precio')"
                            required
                        />
                        <x-input-error class="mt-2" :messages="$errors->get('precio')" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('products.index') }}">
                            <x-secondary-button>
                                {{ __('Cancelar') }}
                            </x-secondary-button>
                        </a>

                        <x-primary-button>
                            {{ __('Guardar producto') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

