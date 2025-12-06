<?php
namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario'; // Ajusta según tu tabla
    protected $allowedFields = ['nombre', 'email', 'password', 'rol']; // Campos que se pueden insertar/actualizar
    protected $useTimestamps = true; // Si tu tabla tiene created_at, updated_at
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    // Validación
    protected $validationRules = [
        'nombre' => 'required|min_length[3]',
        'email' => 'required|valid_email',
        'password' => 'required|min_length[6]'
    ];
    
    protected $validationMessages = [
        'nombre' => [
            'required' => 'El nombre es obligatorio',
            'min_length' => 'El nombre debe tener al menos 3 caracteres'
        ],
        'email' => [
            'required' => 'El email es obligatorio',
            'valid_email' => 'Debe ser un email válido'
        ],
        'password' => [
            'required' => 'La contraseña es obligatoria',
            'min_length' => 'La contraseña debe tener al menos 6 caracteres'
        ]
    ];
}