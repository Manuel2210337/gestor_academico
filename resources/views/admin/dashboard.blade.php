<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight">
            {{ __('Panel de Control - Administrador (Profesor)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <h3 class="text-lg font-bold mb-2 text-gray-800">¡Bienvenido al panel protegido!</h3>
                <p class="text-sm text-gray-600">Si estás viendo esto, significa que el Middleware detectó que tu usuario tiene el campo <b>role = 'admin'</b> en la base de datos.</p>
            </div>
        </div>
    </div>
</x-app-layout>