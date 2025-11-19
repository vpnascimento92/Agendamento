<?php

namespace App\Controllers;

use App\Models\AgendamentoModel;

class AgendamentoController extends BaseController
{
    public function atualizarStatus() 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $dados = $this->request->getJSON(true);
        $id = $dados["id"];
        $status = $dados["status"];
    
        $model = new AgendamentoModel();
    
        // Busca o agendamento para verificar se o cliente_id bate
        $agendamento = $model->find($id);
    
        if (!$agendamento) {
            return $this->send("Agendamento não encontrado.", 400);
        }
    
        return $this->send($model->update($id, ['status' => $status]), 200);
    }
    

    public function porData() 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new AgendamentoModel();
        $dados = $this->request->getJSON(true);
        $profissional_id = $dados["profissional_id"];
        $data = $dados["data"];
        $dados = $model
            ->select("
                servico.duracao, 
                servico.nome as servico_nome, 
                agendamento.*, 
                cliente.nome as cliente_nome, 
                cliente.telefone as cliente_telefone, 
                contato.nome as contato_nome, 
                contato.telefone as contato_telefone
            ")
            ->join("servico", "servico.id = agendamento.servico_id")
            ->join("cliente", "cliente.id = agendamento.cliente_id", "left")
            ->join("contato", "contato.id = agendamento.contato_id", "left")
            ->where("agendamento.profissional_id >=", $profissional_id)
            ->where("data_agendamento >=", $data . ' 00:00:00')
            ->where("data_agendamento <=", $data . ' 23:59:59')
            ->orderBy("data_agendamento")
            ->find();

      /*
        $agendamentos = array_merge(
            $dados,
            $model
            ->select("servico.duracao, servico.nome as servico_nome, agendamento.*, contato.nome as cliente_nome, contato.telefone as contato_telefone")
            ->join("servico", "servico.id = agendamento.servico_id")
            ->join("contato", "contato.id = agendamento.contato_id")
            ->where("agendamento.profissional_id >=", $profissional_id)
            ->where("data_agendamento >=", $data . ' 00:00:00')
            ->where("data_agendamento <=", $data . ' 23:59:59')
            ->orderBy("data_agendamento")
            ->find()
        );*/

        return $this->send($dados , 200);
    }
    

    public function porCliente() 
    {
        $tokenAPI = $this->request->getHeaderLine("Token");

        if ($tokenAPI == null || $tokenAPI != env("integracao.token")) {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        $model = new AgendamentoModel();
        $js = $this->request->getJSON(true);
        $profissional_id = $js["profissional_id"];
        $cliente_telefone = $js["cliente_telefone"];
        $formaMSG = isset($js["formaMSG"]) ? $js["formaMSG"] : null;
        $atuais = isset($js["atuais"]) ? $js["atuais"] : true;
        $query = $model
            ->select("servico.duracao, servico.nome as servico_nome, agendamento.*, cliente.nome as cliente_nome, ")
            ->join("servico", "servico.id = agendamento.servico_id")
            ->join("cliente", "cliente.id = agendamento.cliente_id")
            ->where("agendamento.profissional_id >=", $profissional_id)
            ->where("cliente.telefone", $cliente_telefone)
            ->orderBy("data_agendamento");

        if ($atuais == true) {
            $query = $query->where("data_agendamento >=", date("Y-m-d H:i:s"));
        }

        $dados = $query->find();


        if($formaMSG == null) {
            return $this->send($dados , 200);
        }
        $msg = "";

        foreach ($dados as $dado) {
            $data = date("d/m/Y H:i", strtotime($dado["data_agendamento"]));
            $msg .= $data . " - " . $dado["servico_nome"] . "\n";
        }

        return $this->send([
            "mensagem" => $msg,
        ] , 200);
    }

    public function getAll() 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $resultados = [];
        $model = new AgendamentoModel();
        $dados = $this->request->getJSON(true);
    
        if (isset($dados["profissional_id"])) {
            $resultados = $model->getAllByProfissional($this->getIdEmpresa(), $dados["profissional_id"]);
        } else {
            $resultados = $model->getAll($this->getIdEmpresa());
        }

        return $this->send($resultados , 200);
    }

    public function agendar() 
    {
        if ($this->getIdCliente() == null) {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
    
        $model = new AgendamentoModel();
        $dados = $this->request->getJSON(true);
    
        if (empty($dados["data_agendamento"])) {
            return $this->response->setJSON(["erro" => "Data do agendamento é obrigatória."])->setStatusCode(400);
        }
    
        $dados["cliente_id"] = $this->getIdCliente();
        $dados["status"] = "pendente";
        $dados["data_criacao"] = date("Y-m-d H:i:s");

        $agendamento = $model->where("data_agendamento", $dados["data_agendamento"])
            ->where("profissional_id", $dados["profissional_id"])
            ->where("servico_id", $dados["servico_id"])
            ->where("cliente_id", $this->getIdCliente())
            ->first();
            
        if ($agendamento) {
            return $this->response->setJSON(["erro" => "Agendamento já existe para este horário."])->setStatusCode(400);
        }
    
        return $this->send($model->insert($dados) > 0, 200);
    }

    public function agendarPorFuncionario() 
    {
        if ($this->getIdEmpresa() == null) {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
    
        $model = new AgendamentoModel();
        $dados = $this->request->getJSON(true);
    
        if (empty($dados["data_agendamento"])) {
            return $this->response->setJSON(["erro" => "Data do agendamento é obrigatória."])->setStatusCode(400);
        }
    
        $dados["status"] = "pendente";
        $dados["data_criacao"] = date("Y-m-d H:i:s");

        $agendamento = $model->where("data_agendamento", $dados["data_agendamento"])
            ->where("profissional_id", $dados["profissional_id"])
            ->where("servico_id", $dados["servico_id"])
            ->where("contato_id", $dados["contato_id"])
            ->first();
            
        if ($agendamento) {
            return $this->response->setJSON(["erro" => "Agendamento já existe para este horário."])->setStatusCode(400);
        }
    
        return $this->send($model->insert($dados) > 0, 200);
    }
}
