<?php

namespace App\Models;

use CodeIgniter\Model;

class AgendamentoModel extends Model
{
    // Nome da tabela
    protected $table = 'agendamento';
    
    // Chave primária
    protected $primaryKey = 'id';
    
    // Campos permitidos para inserção ou atualização
    protected $allowedFields = ['profissional_id', 'cliente_id', 'contato_id', 'data_agendamento', 'status', 'servico_id', 'data_criacao', 'data_alteracao', 'empresa_id'];

    public function porClienteData($clienteId, $data)
    {
        return $this
        ->join("servico", "servico.id = agendamento.servico_id")
        ->where("cliente_id", $clienteId)
        ->where("data_agendamento >=", $data . ' 00:00:00')
        ->where("data_agendamento <=", $data . ' 23:59:59')
        ->find();
    }

    public function porContato($contatoId, $data)
    {
        return $this
        ->join("servico", "servico.id = agendamento.servico_id")
        ->where("contato_id", $contatoId)
        ->where("data_agendamento >=", $data . ' 00:00:00')
        ->where("data_agendamento <=", $data . ' 23:59:59')
        ->find();
    }

    public function porProfissionalData($profissional_id, $data)
    {
        return $this
        ->join("servico", "servico.id = agendamento.servico_id")
        ->where("agendamento.profissional_id", $profissional_id)
        ->where("data_agendamento >=", $data . ' 00:00:00')
        ->where("data_agendamento <=", $data . ' 23:59:59')
        ->find();
    }
}
