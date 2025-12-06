<?php
namespace App\Models;

use CodeIgniter\Model;

class UnidadModel extends Model
{
    // Nombre exacto de tu tabla
    protected $table = 'unidad';
    
    // Llave primaria EXACTA como en tu tabla
    protected $primaryKey = 'id';
    
    // Tipo de retorno (array o object)
    protected $returnType = 'array';
    
    // Usar timestamps? Tu tabla NO tiene created_at/updated_at
    protected $useTimestamps = false;
    
    // Campos que se pueden insertar/actualizar
    // NO incluir: id (es autoincrement), ni campos de relaciones si son FK
    protected $allowedFields = [
        'placa_unidad',
        'modelo_unidad',
        'capacidad_unidad',
        'estado_unidad',
        'Ruta_id_ruta',
        'Ubicacion_id_ubicación'
    ];
    
    // Validaciones
    protected $validationRules = [
        'placa_unidad' => 'required|min_length[3]|max_length[45]',
        'modelo_unidad' => 'required|max_length[45]',
        'capacidad_unidad' => 'required|numeric',
        'estado_unidad' => 'required|max_length[50]',
        'Ruta_id_ruta' => 'required|integer',
        'Ubicacion_id_ubicación' => 'required|integer'
    ];
    
    protected $validationMessages = [
        'placa_unidad' => [
            'required' => 'La placa es obligatoria',
            'min_length' => 'La placa debe tener al menos 3 caracteres',
            'max_length' => 'La placa no puede exceder 45 caracteres'
        ],
        'modelo_unidad' => [
            'required' => 'El modelo es obligatorio',
            'max_length' => 'El modelo no puede exceder 45 caracteres'
        ],
        'capacidad_unidad' => [
            'required' => 'La capacidad es obligatoria',
            'numeric' => 'La capacidad debe ser un número'
        ],
        'estado_unidad' => [
            'required' => 'El estado es obligatorio',
            'max_length' => 'El estado no puede exceder 50 caracteres'
        ],
        'Ruta_id_ruta' => [
            'required' => 'El ID de ruta es obligatorio',
            'integer' => 'El ID de ruta debe ser un número entero'
        ],
        'Ubicacion_id_ubicación' => [
            'required' => 'El ID de ubicación es obligatorio',
            'integer' => 'El ID de ubicación debe ser un número entero'
        ]
    ];
    
    // Eventos del modelo (opcional)
    protected $beforeInsert = [];
    protected $beforeUpdate = [];
    
    /**
     * Obtener datos formateados para selects
     */
    public function getForSelect()
    {
        $unidades = $this->select('id, placa_unidad, modelo_unidad')
                         ->orderBy('placa_unidad', 'ASC')
                         ->findAll();
        
        $result = [];
        foreach ($unidades as $unidad) {
            $result[$unidad['id']] = $unidad['placa_unidad'] . ' - ' . $unidad['modelo_unidad'];
        }
        
        return $result;
    }
}