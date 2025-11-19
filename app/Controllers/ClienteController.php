<?php

namespace App\Controllers;

use App\Models\ClienteModel;

class ClienteController extends BaseController
{
    public function post()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ClienteModel();
        $dados = $this->request->getJSON(true);
        $model->post($dados);

        return $this->send(["m" => "Inserido com sucesso"] , 200);
    }

    public function auth()
    {
        $model = new ClienteModel();
        $dados = $this->request->getJSON(true);
        $encrypter = \Config\Services::encrypter();

        // Verifica se existe cliente com o telefone
        $clienteExistente = $model->where('telefone', $dados['telefone'])->first();

        $id = null;

        if ($clienteExistente) {
            $id = $clienteExistente['id'];
        } else {
            $id = $model->insert($dados);
        }

        $token = $encrypter->encrypt(json_encode([
            "datahora" => date("Y-m-d H:i:s"),
            "cliente_id" => $id,
        ]));

        $token = base64_encode($token);

        if ($token) {
            return $this->send($token, 200);
        } else {
            return $this->send(['erro' => 'Email ou senha inválidos'], 401);
        }
    }


    public function get($id) 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        if($this->getIdCliente() != $id)
        {
            return $this->send(["erro" => "Id é diferente do token"], 401);
        }

        $model = new ClienteModel();
        $dados = $model->find($id);

        
        return $this->send($dados , 200);
    }

    public function put()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ClienteModel();
        $dados = $this->request->getJSON(true);
        $id = $dados['id'] ?? null;
    
        if (!$id) {
            return $this->send(["erro" => "ID não informado"], 400);
        }
    
        $d = $model->find($id);
        if (!$d) {
            return $this->send(["erro" => "Cliente não encontrado"], 404);
        }
    
        $dados['data_alteracao'] = $model->now();
    
        $model->update($id, $dados);
    
        return $this->send(["m" => "Atualizado com sucesso"], 200);
    }
    
    public function delete()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ClienteModel();
        $dados = $this->request->getJSON(true);
        $id = $dados['id'] ?? null;
    
        if (!$id) {
            return $this->send(["erro" => "ID não informado"], 400);
        }
    
        $d = $model->find($id);
        if (!$d) {
            return $this->send(["erro" => "Cliente não encontrado"], 404);
        }
    
        $model->delete($id);
    
        return $this->send(["m" => "Deletado com sucesso"], 200);
    }
    
}
