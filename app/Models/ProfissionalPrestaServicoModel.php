<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfissionalPrestaServicoModel extends Model
{
    // Nome da tabela
    protected $table = 'profissional_presta_servico';
    
    // Chave primária
    protected $primaryKey = 'id';
    
    // Campos permitidos para inserção ou atualização
    protected $allowedFields = ['profissional_id', 'servico_id', 'data_criacao', 'data_alteracao', 'empresa_id'];
}
