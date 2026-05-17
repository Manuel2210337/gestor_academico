<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectApiController extends Controller
{
    // 1. GET - Listar todos los proyectos (Endpoint 1)
    public function index()
    {
        $projects = Project::with('tasks')->get();
        return response()->json([
            'success' => true,
            'message' => 'Lista de proyectos recuperada con éxito',
            'data' => $projects
        ], 200);
    }

    // 2. GET - Mostrar un solo proyecto por su ID (Endpoint 2)
    public function show($id)
    {
        $project = Project::with('tasks')->find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Proyecto no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $project
        ], 200);
    }

    // 3. POST - Crear un nuevo proyecto (Endpoint 3)
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = Project::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Proyecto creado desde la API',
            'data' => $project
        ], 201);
    }

    // 4. PUT - Actualizar un proyecto existente (Endpoint 4)
    public function update(Request $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Proyecto no encontrado'
            ], 404);
        }

        $project->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Proyecto actualizado desde la API',
            'data' => $project
        ], 200);
    }

    // 5. DELETE - Eliminar un proyecto (Endpoint 5)
    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Proyecto no encontrado'
            ], 404);
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Proyecto eliminado correctamente desde la API'
        ], 200);
    }
}