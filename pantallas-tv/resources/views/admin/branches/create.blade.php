<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nueva sucursal
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.branches.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Código (único)</label>
                            <input name="code" value="{{ old('code') }}"
                                   class="mt-1 w-full rounded-lg border-gray-300"
                                   placeholder="SUC001" required>
                            @error('code') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nombre (único)</label>
                            <input name="name" value="{{ old('name') }}"
                                   class="mt-1 w-full rounded-lg border-gray-300"
                                   placeholder="Sucursal Centro" required>
                            @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="is_active" value="1"
                                   class="rounded border-gray-300" {{ old('is_active') ? 'checked' : '' }}>
                            <label class="text-sm text-gray-700">Activa</label>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.branches.index') }}"
                               class="px-4 py-2 rounded-lg bg-gray-100 hover:bg-gray-200">
                                Cancelar
                            </a>
                            <button class="px-4 py-2 rounded-lg bg-gray-900 text-white hover:bg-black">
                                Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
