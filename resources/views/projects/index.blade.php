<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestor de Proyectos Académicos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Crear Nuevo Proyecto Académico</h2>
                        <p class="mt-1 text-sm text-gray-600">Registra un nuevo proyecto para comenzar a administrar sus tareas.</p>
                    </header>

                    <form method="post" action="{{ route('projects.store') }}" class="mt-6 space-y-6">
                        @csrf
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Título del Proyecto</label>
                            <input type="text" name="title" value="{{ old('title') }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            
                            @error('title')
                                <span class="text-red-600 text-xs mt-1 block font-semibold">{{ $message }}</span>
                            </error>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Descripción</label>
                            <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                            
                            @error('description')
                                <span class="text-red-600 text-xs mt-1 block font-semibold">{{ $message }}</span>
                            </error>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Guardar Proyecto
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Mis Proyectos Registrados</h2>
                
                @if($projects->isEmpty())
                    <p class="text-sm text-gray-600">No tienes proyectos creados todavía.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($projects as $project)
                            <div class="border p-5 rounded-lg bg-gray-50 shadow-sm flex flex-col justify-between">
                                <div>
                                    <h3 class="font-bold text-xl text-indigo-700 border-b pb-2">{{ $project->title }}</h3>
                                    <p class="text-gray-600 text-sm mt-2 mb-4">{{ $project->description ?? 'Sin descripción.' }}</p>
                                </div>
                                
                                <div class="mt-6 flex items-center justify-between border-t pt-4">
                                    <form method="POST" action="{{ route('projects.update', $project) }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-3 py-1 text-xs font-semibold rounded-full {{ $project->status === 'completado' ? 'bg-green-200 text-green-800 hover:bg-green-300' : 'bg-gray-200 text-gray-800 hover:bg-gray-300' }}">
                                            Estatus: {{ ucfirst($project->status) }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este proyecto?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center p-2 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-md">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>