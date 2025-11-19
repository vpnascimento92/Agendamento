<?php

namespace App\Controllers;

use App\Models\EmpresaModel;
use App\Models\ProfissionalModel;

class EmpresaController extends BaseController
{
    public function get($id)
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new EmpresaModel();
        $empresa = $model->find($id);

        if ($empresa) {
            return $this->send($empresa, 200);
        } else {
            return $this->send(['erro' => 'Empresa não encontrada'], 404);
        }
    }
    
    public function idiomaPorIdProfissional()
    {
        $model = new ProfissionalModel();
        
        $dados = $this->request->getJSON(true);

        $empresa = $model->select("empresa.idioma")
                    ->join("empresa", "empresa.id = profissional.empresa_id")
                    ->where("profissional.id", $dados["profissional_id"])->first();

        if ($empresa) {
            return $this->send($empresa["idioma"], 200);
        } else {
            return $this->send(['erro' => 'Empresa não encontrada'], 404);
        }
    }

    public function put()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $dados = $this->request->getJSON(true);

        $model = new EmpresaModel();
        $model->put($dados);

        return $this->send(["m" => $dados], 200);
    }

    public function alterarSenha()
    {
        $tokenAPI = $this->request->getHeaderLine("Token");

        if ($tokenAPI == null || $tokenAPI != env("integracao.criarEmpresa")) {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $dados = $this->request->getJSON(true);

        if($dados["email"] == null || $dados["senha"] == null)
        {
            return $this->response->setJSON(["erro" => "Email ou senha inválidos."])->setStatusCode(401);
        }

        $dados["senha"] = password_hash($dados["senha"], PASSWORD_BCRYPT);

        $model = new EmpresaModel();

        return $this->send($model->where('email', $dados['email'])->set(['senha' => password_hash($dados["senha"], PASSWORD_BCRYPT)])->update(), 200);
    }

    public function create()
    {
        $tokenAPI = $this->request->getHeaderLine("Token");

        if ($tokenAPI == null || $tokenAPI != env("integracao.criarEmpresa")) {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        $dados = $this->request->getJSON(true);

        if($dados["email"] == null || $dados["senha"] == null)
        {
            return $this->response->setJSON(["erro" => "Email ou senha inválidos."])->setStatusCode(401);
        }

        $dados["senha"] = password_hash($dados["senha"], PASSWORD_BCRYPT);

        $model = new EmpresaModel();
        $empresa = $model->where("email", $dados["email"])->first() ?? null;
        if ($empresa) {
            return $this->send(['erro' => 'Email já cadastrado'], 401);
        }
        $model->insert($dados);

        return $this->send(true , 200);
    }

    public function auth()
    {
        $model = new EmpresaModel();
        $dados = $this->request->getJSON(true);

        $encrypter = \Config\Services::encrypter();
        $empresa = $model->where("email", $dados["email"])->first() ?? null;
        
        if ($empresa) {
            $senha = $empresa["senha"];
            if (!password_verify($dados["senha"], $senha)) {
                return $this->send(['erro' => 'Email ou senha inválidos'], 401);
            }
        } else {
            return $this->send(['erro' => 'Email ou senha inválidos'], 401);
        }

        $token = $encrypter->encrypt(json_encode([
            "datahora" => date("Y-m-d H:i:s"),
            "empresa_id" => $empresa["id"],
        ]));

        $token = base64_encode($token);

        if ($token) {
            return $this->send([
                "token" => $token,
                "idioma" => $empresa["idioma"]
            ], 200);
        } else {
            return $this->send(['erro' => 'Email ou senha inválidos'], 401);
        }
    }
}
