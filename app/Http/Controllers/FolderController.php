<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class FolderController extends Controller
{
    /**
     * Muestra la vista principal con el listado de carpetas creadas.
     */
    public function index()
    {
        // Obtener todas las carpetas ordenadas por fecha de creación (de la más nueva a la más antigua)
        $folders = Folder::orderBy('created_at', 'desc')->get();
        return view('folders', compact('folders'));
    }

    /**
     * Este método no es necesario ya que usaremos un modal interactivo en la misma vista.
     */
    public function create()
    {
        return abort(404);
    }

    /**
     * Guarda una nueva carpeta en la base de datos.
     */
    public function store(Request $request)
    {
        // Crear el validador manualmente
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('folders', 'name')->whereNull('deleted_at')
            ],
            'description' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'icon' => 'nullable|string|max:50',
        ], [
            'name.required' => 'El nombre de la carpeta es obligatorio.',
            'name.max' => 'El nombre de la carpeta no puede superar los 50 caracteres.',
            'name.unique' => 'Ya existe una carpeta activa con este nombre.',
            'description.max' => 'La descripción no puede superar los 255 caracteres.',
        ]);

        // Si falla la validación, devolver JSON explícito con errores y código 422
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Los datos proporcionados no son válidos.',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        // Crear la carpeta
        $folder = Folder::create($validated);

        // Devolver respuesta en formato JSON para el manejo AJAX interactivo
        return response()->json([
            'success' => true,
            'message' => '¡Carpeta creada exitosamente!',
            'folder' => $folder
        ], 201);
    }

    /**
     * Retorna los datos de una carpeta específica en formato JSON.
     */
    public function show(Folder $folder)
    {
        return response()->json([
            'success' => true,
            'folder' => $folder
        ]);
    }

    /**
     * Este método no es necesario ya que usaremos un modal de edición interactivo.
     */
    public function edit(Folder $folder)
    {
        return abort(404);
    }

    /**
     * Actualiza los datos de la carpeta especificada.
     */
    public function update(Request $request, Folder $folder)
    {
        // Crear el validador manualmente
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('folders', 'name')->ignore($folder->id)->whereNull('deleted_at')
            ],
            'description' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'icon' => 'nullable|string|max:50',
        ], [
            'name.required' => 'El nombre de la carpeta es obligatorio.',
            'name.max' => 'El nombre de la carpeta no puede superar los 50 caracteres.',
            'name.unique' => 'Ya existe otra carpeta activa con este nombre.',
            'description.max' => 'La descripción no puede superar los 255 caracteres.',
        ]);

        // Si falla la validación, devolver JSON explícito con errores y código 422
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Los datos proporcionados no son válidos.',
                'errors' => $validator->errors()
            ], 422);
        }

        $validated = $validator->validated();

        // Actualizar la carpeta
        $folder->update($validated);

        return response()->json([
            'success' => true,
            'message' => '¡Carpeta actualizada exitosamente!',
            'folder' => $folder
        ]);
    }

    /**
     * Elimina la carpeta especificada de forma lógica (Soft Delete).
     */
    public function destroy(Folder $folder)
    {
        $folder->delete();

        return response()->json([
            'success' => true,
            'message' => '¡Carpeta eliminada correctamente!'
        ]);
    }
}

