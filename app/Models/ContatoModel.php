<?php

namespace App\Models;

use CodeIgniter\Model;

class ContatoModel extends Model
{
    // Nome da tabela
    protected $table = 'contato';
    
    // Chave primária
    protected $primaryKey = 'id';
    
    // Campos permitidos para inserção ou atualização
    protected $allowedFields = ['nome', 'telefone', 'email', 'data_alteracao', 'empresa_id'];
}
