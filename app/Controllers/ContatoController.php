<?php

namespace App\Controllers;

use App\Models\ContatoModel;

class ContatoController extends BaseController
{
    public function inserir()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new ContatoModel();
        $dados = $this->request->getJSON(true);
        $dados["empresa_id"] = $this->getIdEmpresa();

        return $this->send($model->post($dados), 200);
    }

    public function listar()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        $model = new ContatoModel();
        $contato = $model->where('empresa_id', $this->getIdEmpresa())
                         ->findAll();

        if ($contato) {
            return $this->send($contato, 200);
        } else {
            return $this->send(['erro' => 'Contato não encontrado'], 404);
        }
    }

    public function editar()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        $model = new ContatoModel();
        $dados = $this->request->getJSON(true);
        
        if ($model->update($dados["id"], $dados)) {
            return $this->send(true, 200);
        } else {
            return $this->send(false, 500);
        }
    }
}
