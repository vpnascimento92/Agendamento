<?php

namespace App\Controllers;

use App\Models\ProfissionalModel;

class ProfissionalController extends BaseController
{
    public function post()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ProfissionalModel();
        $dados = $this->request->getJSON(true);
        $dados["empresa_id"] = $this->getIdEmpresa();

        return $this->send($model->post($dados) , 200);
    }

    public function get($id) 
    {
        $model = new ProfissionalModel();
        $dados = $model->find($id);
        return $this->send($dados , 200);
    }

    public function getWithServico($id) 
    {
        $tokenAPI = $this->request->getHeaderLine("Token");

        if ($tokenAPI == null || $tokenAPI != env("integracao.token")) {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        $model = new ProfissionalModel();
        $dados = $model->find($id);

        $servicoModel = new \App\Models\ServicoModel();
        $servicos = $servicoModel->where("profissional_id", $id)->find();

        $dados["servicos"] = $servicos;

        return $this->response->setJSON($dados)->setStatusCode(200);
    }


    public function getAll() 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ProfissionalModel();
        $dados = $model->getAll($this->getIdEmpresa());
        return $this->send($dados, 200);
    }

    public function put()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ProfissionalModel();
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
    
        $dados['empresa_id'] = $empresaId;
        $dados['data_alteracao'] = $model->now();
    
        return $this->send($model->update($id, $dados), 200);
    }
    
    public function delete()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ProfissionalModel();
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
