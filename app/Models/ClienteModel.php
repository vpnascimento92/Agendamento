<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    // Nome da tabela
    protected $table = 'cliente';
    
    // Chave primária
    protected $primaryKey = 'id';
    
    // Campos permitidos para inserção ou atualização
    protected $allowedFields = ['nome', 'telefone', 'email', 'data_alteracao'];
}
