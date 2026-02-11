<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Package;

class PackageController extends Controller
{
    
     // GET /api/packages
     // Listado de paquetes con filtros y paginación
     
    public function index(Request $request)
{
    $query = Package::query();

    // Filtro por tipo de paquete
    if ($request->filled('tipo_paquete')) {
        $query->where('tipo_paquete', 'like', '%' . $request->tipo_paquete . '%');
    }

    // Filtro por peso mínimo
    if ($request->filled('min_peso')) {
        $query->where('peso', '>=', $request->min_peso);
    }

    // Filtro por peso máximo
    if ($request->filled('max_peso')) {
        $query->where('peso', '<=', $request->max_peso);
    }

    // Paginación configurable
    $perPage = $request->get('per_page', 10);

    $packages = $query->paginate($perPage);

    return response()->json($packages);
}
    
     // GET /api/packages/{id}
     // Detalle de un paquete
     
    public function show($id)
    {
        $package = Package::findOrFail($id);
        return response()->json($package, 200);
    }
    
     // POST /api/packages
     // Crear paquete
     
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_paquete' => 'required|string|max:100',
            'peso'         => 'required|numeric|min:0.1',
        ]);

        $package = Package::create($validated);

        return response()->json([
            'message' => 'Paquete creado correctamente',
            'data' => $package
        ], 201);
    }
    
     // PUT /api/packages/{id}
     // Actualización 
     
    public function update(Request $request, $id)
{
    $package = Package::find($id);

    if (!$package) {
        return response()->json([
            'message' => 'Paquete no encontrado'
        ], 404);
    }

    $validated = $request->validate([
        'tipo_paquete' => 'required|string|max:100',
        'peso' => 'required|numeric|min:0.1',
    ]);

    $package->update($validated);

    return response()->json([
        'message' => 'Paquete actualizado correctamente',
        'data' => $package
    ]);
}
    
     // DELETE /api/packages/{id}
     // Borrado lógico
     
    public function destroy($id)
{
    $package = Package::find($id);

    if (!$package) {
        return response()->json([
            'message' => 'Paquete no encontrado'
        ], 404);
    }

    $package->delete();

    return response()->json([
        'message' => 'Paquete eliminado correctamente'
    ], 200);
}   
    
}
