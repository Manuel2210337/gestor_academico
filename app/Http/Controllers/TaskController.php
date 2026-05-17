<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Guardar una nueva tarea en un proyecto
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Creamos la tarea asociada a este proyecto
        Task::create([
            'project_id' => $project->id,
            'name' => $request->name,
            'is_completed' => false,
        ]);

        return redirect()->route('projects.index')->with('success', '¡Tarea agregada al proyecto!');
    }

    // Eliminar una tarea
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('projects.index')->with('success', '¡Tarea eliminada!');
    }
}