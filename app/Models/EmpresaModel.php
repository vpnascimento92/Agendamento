<?php

namespace App\Models;

use CodeIgniter\Model;

class EmpresaModel extends Model
{
    protected $table = 'empresa';
    protected $allowedFields = ['nome', 'data_alteracao', 'email', 'senha', 'data_login', 'idioma'];

    public function get($id)
    {
        return $this->where('id', $id)->get($id) ?? [];
    }

    public function put($empresa)
    {
        $id = $empresa['id'] ?? null;
    
        if (!$id) {
            throw new \Exception('ID é obrigatório para atualização');
        }
        $empresa['data_alteracao'] = $this->now();
        // Remove o ID dos dados, caso contrário ele tenta atualizar o campo 'id'
        unset($empresa['id']);
    
        return $this->update($id, $empresa);
    }
    
}
