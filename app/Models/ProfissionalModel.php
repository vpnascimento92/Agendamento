<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfissionalModel extends Model
{
    // Nome da tabela
    protected $table = 'profissional';
    
    // Chave primária
    protected $primaryKey = 'id';
    
    // Campos permitidos para inserção ou atualização
    protected $allowedFields = ['nome', 'especialidade', 'data_criacao', 'data_alteracao', 'empresa_id', 'ativo'];

    // Regras de validação
    protected $validationRules = [
        'nome' => 'required|min_length[3]|max_length[255]',
        'especialidade' => 'permit_empty|max_length[255]',
    ];

    // Mensagens de erro para as validações
    protected $validationMessages = [
        'nome' => [
            'required' => 'O nome é obrigatório.',
            'min_length' => 'O nome deve ter pelo menos 3 caracteres.',
            'max_length' => 'O nome pode ter no máximo 255 caracteres.'
        ],
        'especialidade' => [
            'max_length' => 'A especialidade pode ter no máximo 255 caracteres.'
        ]
    ];
}
