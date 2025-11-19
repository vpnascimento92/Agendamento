<?php

namespace App\Controllers;

use App\Models\ServicoModel;

class ServicoController extends BaseController
{
    public function post()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ServicoModel();
        $dados = $this->request->getJSON(true);
        $dados["empresa_id"] = $this->getIdEmpresa();
        

        return $this->send($model->post($dados), 200);
    }

    public function get($id) 
    {
        if($this->getIdEmpresa() == null && $this->getIdCliente() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ServicoModel();
        $dados = $model->find($id);
        return $this->send($dados , 200);
    }

    public function getAll($profissional) 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ServicoModel();
        $dados = $model->where("empresa_id", $this->getIdEmpresa())->where("profissional_id", $profissional)->find();
        return $this->send($dados , 200);
    }

    public function getAllCategoria($profissional) 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        return $this->send("1) Tratamento\n2) Mentorias", 401);

        return $this->send([
            [
                "id" => 1,
                "nome" => "Tratamento",
            ],
            [
                "id" => 2,
                "nome" => "Mentorias",
            ],
        ] , 200);
    }

    public function put()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        $model = new ServicoModel();
        $dados = $this->request->getJSON(true);

        if($model->where("id", $dados["id"])->where("empresa_id", $this->getIdEmpresa())->countAllResults() == 0)
        {
            return $this->response->setJSON(["erro" => "Serviço não encontrado."])->setStatusCode(404);
        }
        
        return $this->send($model->update($dados["id"], $dados), 200);
    }
    
    public function delete()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ServicoModel();
        $dados = $this->request->getJSON(true);
        $id = $dados['id'] ?? null;
    
        if (!$id) {
            return $this->send(["erro" => "ID não informado"], 400);
        }
    
        $empresaId = $this->getIdEmpresa();
    
        // Verifica se o profissional existe e pertence à empresa
        $profissional = $model->getOnly($id, $empresaId);
        if (!$profissional) {
            return $this->send(["erro" => "Profissional não encontrado"], 404);
        }
    
        return $this->send($model->delete($id), 200);
    }
}
