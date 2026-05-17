<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // === ENDPOINT PARA LA API (El que te pide el profe para Thunder Client/Postman) ===
    public function apiIndex()
    {
        // Esto va a leer los proyectos del usuario y los va a mandar como JSON limpio
        $projects = Project::where('user_id', Auth::id())->get();
        
        return response()->json([
            'success' => true,
            'data' => $projects
        ], 200);
    }

    // === VISTA WEB (CRUD) ===
    // 1. LEER (Listar los proyectos en pantalla con HTML Puro)
    public function index()
    {
        $projects = Project::where('user_id', Auth::id())->get();

        $cardsHtml = '';
        if ($projects->isEmpty()) {
            $cardsHtml = '<p class="text-sm text-gray-600">No tienes proyectos creados todavía.</p>';
        } else {
            $cardsHtml = '<div class="grid grid-cols-1 md:grid-cols-2 gap-6">';
            foreach ($projects as $project) {
                $statusText = ucfirst($project->status);
                $statusClass = $project->status === 'completado' ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800';
                $description = e($project->description ?? 'Sin descripción.');
                $title = e($project->title);

                $cardsHtml .= "
                    <div class='border p-5 rounded-lg bg-gray-50 shadow-sm flex flex-col justify-between'>
                        <div>
                            <h3 class='font-bold text-xl text-indigo-700 border-b pb-2'>{$title}</h3>
                            <p class='text-gray-600 text-sm mt-2 mb-4'>{$description}</p>
                        </div>
                        
                        <div class='mt-6 flex items-center justify-between border-t pt-4 gap-4'>
                            <form method='POST' action='" . route('projects.update', $project) . "' class='m-0'>
                                <input type='hidden' name='_token' value='" . csrf_token() . "'>
                                <input type='hidden' name='_method' value='PUT'>
                                <button type='submit' class='px-4 py-2 text-xs font-semibold rounded-full {$statusClass} hover:bg-opacity-80 transition shadow-sm'>
                                    Estatus: {$statusText}
                                </button>
                            </form>

                            <form method='POST' action='" . route('projects.destroy', $project) . "' class='m-0' onsubmit='return confirm(\"¿Seguro que deseas eliminar este proyecto?\");'>
                                <input type='hidden' name='_token' value='" . csrf_token() . "'>
                                <input type='hidden' name='_method' value='DELETE'>
                                <button type='submit' class='inline-flex items-center justify-center p-2 bg-red-600 hover:bg-red-700 text-white rounded-md transition shadow-sm w-9 h-9'>
                                    <svg class='w-4 h-4' fill='none' stroke='currentColor' viewBox='0 0 24 24'>
                                        <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16' />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                ";
            }
            $cardsHtml .= '</div>';
        }

        $errors = session('errors') ? session('errors') : new \Illuminate\Support\MessageBag();

        return "
        <!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Gestor de Proyectos</title>
            <link href='https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap' rel='stylesheet'>
            <script src='https://cdn.tailwindcss.com'></script>
        </head>
        <body class='bg-gray-100' style='font-family: \"Figtree\", sans-serif;'>
            <nav class='bg-white border-b border-gray-100 py-4 shadow-sm'>
                <div class='max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center'>
                    <h2 class='font-semibold text-xl text-gray-800 leading-tight'>Gestor de Proyectos Académicos</h2>
                    <a href='/dashboard' class='text-sm text-gray-600 hover:text-gray-900 font-medium'>Regresar al Dashboard</a>
                </div>
            </nav>

            <div class='py-12'>
                <div class='max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 px-4'>
                    " . (session('success') ? "
                    <div class='bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm' role='alert'>
                        <span class='block sm:inline'>" . e(session('success')) . "</span>
                    </div>
                    " : "") . "

                    <div class='p-4 sm:p-8 bg-white shadow sm:rounded-lg'>
                        <div class='max-w-xl'>
                            <header>
                                <h2 class='text-lg font-medium text-gray-900'>Crear Nuevo Proyecto Académico</h2>
                                <p class='mt-1 text-sm text-gray-600'>Registra un nuevo proyecto para comenzar a administrar sus tareas.</p>
                            </header>

                            <form method='post' action='" . route('projects.store') . "' class='mt-6 space-y-6'>
                                <input type='hidden' name='_token' value='" . csrf_token() . "'>
                                <div>
                                    <label class='block font-medium text-sm text-gray-700'>Título del Proyecto</label>
                                    <input type='text' name='title' value='" . e(old('title')) . "' class='mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm' style='border: 1px solid #d1d5db; padding: 0.5rem;'>
                                    " . ($errors->has('title') ? "<span class='text-red-600 text-xs mt-1 block font-semibold'>" . e($errors->first('title')) . "</span>" : "") . "
                                </div>

                                <div>
                                    <label class='block font-medium text-sm text-gray-700'>Descripción</label>
                                    <textarea name='description' rows='3' class='mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm' style='border: 1px solid #d1d5db; padding: 0.5rem;'>" . e(old('description')) . "</textarea>
                                    " . ($errors->has('description') ? "<span class='text-red-600 text-xs mt-1 block font-semibold'>" . e($errors->first('description')) . "</span>" : "") . "
                                </div>

                                <div class='flex items-center gap-4'>
                                    <button type='submit' class='inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition shadow'>
                                        Guardar Proyecto
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class='p-4 sm:p-8 bg-white shadow sm:rounded-lg'>
                        <h2 class='text-lg font-medium text-gray-900 mb-4'>Mis Proyectos Registrados</h2>
                        {$cardsHtml}
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    // 2. CREAR (Guardar el proyecto en la BD)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:5|max:255',
            'description' => 'nullable|string|max:1000',
        ], [
            'title.required' => '¡Oye! El título del proyecto académico es obligatorio.',
            'title.min' => 'El título debe ser más descriptivo (mínimo 5 letras).',
            'description.max' => 'La descripción es demasiado larga (máximo 1000 letras).',
        ]);

        Project::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('projects.index')->with('success', '¡Proyecto académico creado con éxito!');
    }

    // 3. ACTUALIZAR (Cambiar el estatus del proyecto)
    public function update(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $nuevoEstatus = ($project->status === 'en progreso') ? 'completado' : 'en progreso';
        
        $project->update([
            'status' => $nuevoEstatus
        ]);

        return redirect()->route('projects.index')->with('success', '¡Estatus del proyecto actualizado!');
    }

    // 4. ELIMINAR (Borrar el proyecto de la BD)
    public function destroy(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', '¡Proyecto eliminado correctamente!');
    }
}