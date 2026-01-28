<?php

namespace App\Http\Controllers;

// Agregar el modelo Ponente
use App\Models\Ponente;

// Agregar la clase Request para manejar las peticiones
use Illuminate\Http\Request;

// Agregar la clase Validator para validar los datos de la peticion
use Illuminate\Support\Facades\Validator;

class PonenteController extends Controller
{
    /**
     * Mostrar una lista del recurso.
     */
    public function index()
    {
        // Recuperar todos los recursos
        $ponentes = Ponente::all();

        // Retornar los recursos recuperados
        $respuesta = [
            'Ponentes' => $ponentes,
            'status' => 200,
        ];
        return response()->json($respuesta);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required',
            'descripcion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'ubicacion' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Datos faltantes o inválidos',
                'errors' => $validator->errors(),
                'status' => 400,
            ], 400);
        }

        $ponente = Ponente::create($request->only([
            'titulo',
            'descripcion',
            'fecha_inicio',
            'fecha_fin',
            'ubicacion'
        ]));

        return response()->json([
            'ponente' => $ponente,
            'status' => 201,
        ], 201);
    }


    /**
     * Obtener un ponente específico
     */
    public function show($id)
    {
        // Recuperar el recurso especificado
        $ponente = Ponente::find($id);
        // Si el recurso no se pudo recuperar, retornar un mensaje de error
        if (!$ponente) {
            $respuesta = [
                'message' => 'Ponente no encontrado',
                'status' => 404, // No encontrado
            ];
            return response()->json($respuesta, 404);
        }

        // Retornar el recurso recuperado
        $respuesta = [
            'ponente' => $ponente,
            'status' => 200, //ok
        ];
        return response()->json($respuesta);
    }

    /**
     * Actualizar un ponente existente
     */
    public function update(Request $request, $id)
    {
        // Recuperar el recurso especificado en el almacenamiento
        $ponente = Ponente::find($id);

        // Si el recurso no se pudo recuperar, retornar un mensaje de error
        if (!$ponente) {
            $respuesta = [
                'message' => 'Ponente no encontrado',
                'status' => 404, // No encontrado
            ];
            return response()->json($respuesta, 404);
        }

        // Validar que la petición contenga todos los datos necesarios
        $validator = Validator::make($request->all(), [
            'titulo' => 'required',
            'descripcion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'ubicacion' => 'required'
        ]);

        // Si la petici[on no contiene todos los datos necesarios, retornar un mensaje de error
        if ($validator->fails()) {
            $respuesta = [
                'message' => 'Datos faltantes',
                'status' => 400, //Petición inválido
            ];
            return response()->json($respuesta, 400);
        }

        // Actualizar el recurso especificado con los datos de la petición
        $ponente->titulo = $request->titulo;
        $ponente->descripcion = $request->descripcion;
        $ponente->fecha_inicio = $request->fecha_inicio;
        $ponente->fecha_fin = $request->fecha_fin;
        $ponente->ubicacion = $request->ubicacion;
        $ponente->save();

        //Retornar el recurso actualizado
        $respuesta = [
            'ponente' => $ponente,
            'status' => 200, // ok 
        ];
        return response()->json($respuesta);
    }

    /**
     * Remove the specified resource from storage.
     * Eliminar un ponente específico
     */
    public function destroy($id)
    {
        // Recuperar el recurso especificado
        $ponente = Ponente::find($id);

        // Si el recurso no se pudo recuperar, retornar un mensaje de error

        if (!$ponente) {
            $respuesta = [
                'message' => 'Ponente no encontrado',
                'status' => 404, // No encontrado
            ];
            return response()->json($respuesta, 404);
        }

        // Eliminar el recurso especificado
        $ponente->delete();

        // Retornar un mensaje de éxito
        $respuesta = [
            'message' => 'Ponente eliminado',
            'status' => 200, // ok
        ];
        return response()->json($respuesta);
    }
}
