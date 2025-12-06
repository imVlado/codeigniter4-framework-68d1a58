<?php
namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UnidadModel;
use CodeIgniter\API\ResponseTrait;

class Unidades extends BaseController
{
    use ResponseTrait;
    
    protected $unidadModel;
    
    public function __construct()
    {
        $this->unidadModel = new UnidadModel();
        
        // Headers CORS simples
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-API-Key');
        
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            header('HTTP/1.1 200 OK');
            exit();
        }
    }
    
    /**
     * GET /api/unidades
     * Listar TODAS las unidades
     */
    public function index()
    {
        try {
            $unidades = $this->unidadModel->findAll();
            
            return $this->respond([
                'status' => true,
                'message' => 'Unidades obtenidas correctamente',
                'data' => $unidades,
                'total' => count($unidades)
            ], 200);
            
        } catch (\Exception $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error al obtener unidades: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * GET /api/unidades/{id}
     * Obtener UNA unidad por ID
     */
    public function show($id = null)
    {
        try {
            $unidad = $this->unidadModel->find($id);
            
            if (!$unidad) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Unidad no encontrada con ID: ' . $id
                ], 404);
            }
            
            return $this->respond([
                'status' => true,
                'message' => 'Unidad obtenida correctamente',
                'data' => $unidad
            ], 200);
            
        } catch (\Exception $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * POST /api/unidades
     * Crear NUEVA unidad
     */
    public function create()
    {
        try {
            // Obtener datos del request
            $data = $this->request->getJSON(true);
            
            // Si no viene JSON, usar post
            if (empty($data)) {
                $data = $this->request->getPost();
            }
            
            // Validar
            if (!$this->validateData($data, $this->unidadModel->validationRules)) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Errores de validación',
                    'errors' => $this->validator->getErrors()
                ], 400);
            }
            
            // Convertir capacidad a decimal si es string
            if (isset($data['capacidad_unidad'])) {
                $data['capacidad_unidad'] = (float) $data['capacidad_unidad'];
            }
            
            // Convertir IDs a enteros
            if (isset($data['Ruta_id_ruta'])) {
                $data['Ruta_id_ruta'] = (int) $data['Ruta_id_ruta'];
            }
            if (isset($data['Ubicacion_id_ubicación'])) {
                $data['Ubicacion_id_ubicación'] = (int) $data['Ubicacion_id_ubicación'];
            }
            
            // Insertar
            $id = $this->unidadModel->insert($data);
            
            if (!$id) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Error al crear la unidad'
                ], 500);
            }
            
            // Obtener unidad creada
            $unidad = $this->unidadModel->find($id);
            
            return $this->respond([
                'status' => true,
                'message' => 'Unidad creada correctamente',
                'data' => $unidad,
                'id' => $id
            ], 201);
            
        } catch (\Exception $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * PUT /api/unidades/{id}
     * Actualizar unidad existente
     */
    public function update($id = null)
    {
        try {
            // Verificar si existe
            $unidad = $this->unidadModel->find($id);
            if (!$unidad) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Unidad no encontrada con ID: ' . $id
                ], 404);
            }
            
            // Obtener datos
            $data = $this->request->getJSON(true);
            if (empty($data)) {
                $data = $this->request->getRawInput();
            }
            
            // No permitir actualizar el ID
            if (isset($data['id'])) {
                unset($data['id']);
            }
            
            // Convertir tipos si existen
            if (isset($data['capacidad_unidad'])) {
                $data['capacidad_unidad'] = (float) $data['capacidad_unidad'];
            }
            if (isset($data['Ruta_id_ruta'])) {
                $data['Ruta_id_ruta'] = (int) $data['Ruta_id_ruta'];
            }
            if (isset($data['Ubicacion_id_ubicación'])) {
                $data['Ubicacion_id_ubicación'] = (int) $data['Ubicacion_id_ubicación'];
            }
            
            // Actualizar
            $updated = $this->unidadModel->update($id, $data);
            
            if (!$updated) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Error al actualizar la unidad'
                ], 500);
            }
            
            // Obtener unidad actualizada
            $unidadActualizada = $this->unidadModel->find($id);
            
            return $this->respond([
                'status' => true,
                'message' => 'Unidad actualizada correctamente',
                'data' => $unidadActualizada
            ], 200);
            
        } catch (\Exception $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * DELETE /api/unidades/{id}
     * Eliminar unidad
     */
    public function delete($id = null)
    {
        try {
            // Verificar si existe
            $unidad = $this->unidadModel->find($id);
            if (!$unidad) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Unidad no encontrada con ID: ' . $id
                ], 404);
            }
            
            // Eliminar
            $deleted = $this->unidadModel->delete($id);
            
            if (!$deleted) {
                return $this->respond([
                    'status' => false,
                    'message' => 'Error al eliminar la unidad'
                ], 500);
            }
            
            return $this->respond([
                'status' => true,
                'message' => 'Unidad eliminada correctamente',
                'id' => $id
            ], 200);
            
        } catch (\Exception $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
        /**
     * Método para preparar datos de prueba
     * GET /api/preparar-pruebas
     */
    public function prepararPruebas()
    {
        try {
            $db = \Config\Database::connect();
            
            // Verificar conexión
            $db->query('SELECT 1');
            
            // Obtener rutas existentes
            $rutas = $db->table('ruta')
                       ->select('id, nombre_ruta, destino_ruta')
                       ->limit(5)
                       ->get()
                       ->getResultArray();
            
            // Obtener ubicaciones existentes
            $ubicaciones = $db->table('ubicacion')
                             ->select('id')
                             ->limit(5)
                             ->get()
                             ->getResultArray();
            
            // Si no hay ubicaciones, intentar ver la estructura
            if (empty($ubicaciones)) {
                // Intentar ver todos los campos de ubicacion
                $ubicacionFields = $db->getFieldNames('ubicacion');
                
                return $this->respond([
                    'status' => true,
                    'message' => 'API funcionando, pero necesitamos estructura de "ubicacion"',
                    'rutas_disponibles' => $rutas,
                    'ubicaciones_disponibles' => 'Tabla vacía o estructura desconocida',
                    'campos_ubicacion' => $ubicacionFields,
                    'instrucciones' => [
                        '1. Ejecuta en phpMyAdmin: SELECT * FROM ubicacion LIMIT 1;',
                        '2. O: DESCRIBE ubicacion;',
                        '3. Comparte el resultado para ajustar el código'
                    ],
                    'ejemplo_para_postman' => [
                        'url' => 'POST http://localhost:8080/api/unidades',
                        'headers' => [
                            'Content-Type' => 'application/json',
                            'Accept' => 'application/json'
                        ],
                        'body' => [
                            'placa_unidad' => 'ABC-123',
                            'modelo_unidad' => 'Toyota Hiace',
                            'capacidad_unidad' => 20,
                            'estado_unidad' => 'Activo',
                            'Ruta_id_ruta' => $rutas[0]['id'] ?? 1,
                            'Ubicacion_id_ubicación' => 1  // Probar con 1
                        ]
                    ]
                ]);
            }
            
            // Si hay datos, devolverlos
            return $this->respond([
                'status' => true,
                'message' => 'Datos disponibles para pruebas',
                'rutas_disponibles' => $rutas,
                'ubicaciones_disponibles' => $ubicaciones,
                'ejemplo_para_postman' => [
                    'url' => 'POST http://localhost:8080/api/unidades',
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json'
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
            
        } catch (\Exception $e) {
            return $this->respond([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'solución' => 'Verifica que las tablas ruta y ubicacion existan en tu base de datos'
            ], 500);
        }
    }
    /**
     * Métodos alias para compatibilidad con tus rutas
     */
    public function agregar()
    {
        return $this->create();
    }
    
    public function editar($id = null)
    {
        return $this->update($id);
    }
    
    public function eliminar($id = null)
    {
        return $this->delete($id);
    }

    
}