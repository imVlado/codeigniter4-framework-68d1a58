public function prepararPruebas()
{
    $db = \Config\Database::connect();
    
    // 1. Verificar/crear rutas
    $rutasCount = $db->table('ruta')->countAllResults();
    if ($rutasCount == 0) {
        $db->table('ruta')->insertBatch([
            [
                'nombre_ruta' => 'Ruta Centro',
                'destino_ruta' => 'Terminal Central',
                'distancia_km' => 15,
                'duracion_estimada' => '00:45:00'
            ],
            [
                'nombre_ruta' => 'Ruta Norte',
                'destino_ruta' => 'Estación Norte',
                'distancia_km' => 25,
                'duracion_estimada' => '01:15:00'
            ]
        ]);
    }
    
    // 2. Verificar/crear ubicaciones (ajusta según estructura real)
    $ubicacionesCount = $db->table('ubicacion')->countAllResults();
    if ($ubicacionesCount == 0) {
        // Intenta con diferentes nombres de campos
        try {
            $db->table('ubicacion')->insertBatch([
                ['nombre' => 'Terminal Central', 'direccion' => 'Av. Principal 123'],
                ['nombre' => 'Estación Norte', 'direccion' => 'Calle Norte 456']
            ]);
        } catch (\Exception $e) {
            // Si falla, usa estructura alternativa
            $db->table('ubicacion')->insertBatch([
                ['nombre_ubicacion' => 'Terminal Central'],
                ['nombre_ubicacion' => 'Estación Norte']
            ]);
        }
    }
    
    // 3. Obtener datos para usar en Postman
    $rutas = $db->table('ruta')->select('id, nombre_ruta')->get()->getResultArray();
    $ubicaciones = $db->table('ubicacion')->select('id, nombre')->get()->getResultArray();
    
    if (empty($ubicaciones)) {
        $ubicaciones = $db->table('ubicacion')->select('id, nombre_ubicacion as nombre')->get()->getResultArray();
    }
    
    return $this->respond([
        'status' => true,
        'message' => 'Datos preparados para pruebas',
        'rutas_disponibles' => $rutas,
        'ubicaciones_disponibles' => $ubicaciones,
        'ejemplo_postman' => [
            'url' => 'POST http://localhost:8080/api/unidades',
            'headers' => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            'body' => [
                'placa_unidad' => 'ABC-123',
                'modelo_unidad' => 'Toyota Hiace',
                'capacidad_unidad' => 20,
                'estado_unidad' => 'Activo',
                'Ruta_id_ruta' => $rutas[0]['id'] ?? 1,
                'Ubicacion_id_ubicación' => $ubicaciones[0]['id'] ?? 1
            ]
        ]
    ]);
}