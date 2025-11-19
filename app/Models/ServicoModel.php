<?php

namespace App\Models;

use CodeIgniter\Model;

class ServicoModel extends Model
{
    // Nome da tabela
    protected $table = 'servico';
    
    // Chave primária
    protected $primaryKey = 'id';
    
    // Campos permitidos para inserção ou atualização
    protected $allowedFields = ['nome', 'descricao', 'preco', 'duracao', 'data_alteracao', 'empresa_id', 'profissional_id', 'ativo'];
}
