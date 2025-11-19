<?php

namespace App\Controllers;

use App\Models\AgendaModel;
use App\Models\AgendamentoModel;

class AgendaController extends BaseController
{
    public function post()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new AgendaModel();
        $dados = $this->request->getJSON(true);
        
        // Adicionando empresa_id e data_criacao
        $dados["empresa_id"] = $this->getIdEmpresa();
        $dados["data_criacao"] = $model->now();
    
        // Verifica se o horário de início é antes do horário de término
        if (strtotime($dados["hora_inicio"]) >= strtotime($dados["hora_fim"])) {
            return $this->send(["erro" => "O horário de início não pode ser maior ou igual ao horário de término."], 400);
        }
    
        // Verifica se o horário é válido para o dia
        if (strtotime($dados["hora_inicio"]) < strtotime("00:00:00") || strtotime($dados["hora_fim"]) > strtotime("23:59:59")) {
            return $this->send(["erro" => "O horário de agendamento é inválido."], 500);
        }
    
        // Verifica se já existe um agendamento igual antes de inserir
        $jaExiste = $model
            ->where("empresa_id", $dados["empresa_id"])
            ->where("data", $dados["data"])
            ->where("profissional_id", $dados["profissional_id"])
            ->find();
    
        // Verifica sobreposição de horários
        foreach ($jaExiste as $agendamento) {
            $agendamentoInicio = strtotime($agendamento['hora_inicio']);
            $agendamentoFim = strtotime($agendamento['hora_fim']);
            $novoInicio = strtotime($dados["hora_inicio"]);
            $novoFim = strtotime($dados["hora_fim"]);
    
            // Verifica se há sobreposição
            if (($novoInicio < $agendamentoFim) && ($novoFim > $agendamentoInicio)) {
                return $this->send(["erro" => "Este horário já está ocupado, tente outro."], 500);
            }
        }
    
        // Se passou nas validações, insere o novo agendamento
        return $this->send($model->post($dados), 200);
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

        $model = new AgendaModel();
        $dados = $model->find($id);

        
        return $this->send($dados , 200);
    }

    public function getAll() 
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $resultados = [];
        $model = new AgendaModel();
        $dados = $this->request->getJSON(true);
    
        if (isset($dados["profissional_id"])) {
            $resultados = $model->getAllByProfissional($this->getIdEmpresa(), $dados["profissional_id"]);
        } else {
            $resultados = $model->getAll($this->getIdEmpresa());
        }

        return $this->send($resultados , 200);
    }

    public function clienteGetAll() 
    {
        $resultados = [];
        $model = new AgendaModel();
        $dados = $this->request->getJSON(true);
    
        if (isset($dados["profissional_id"])) {
            $resultados = $model
            ->where("data >", date("Y-m-d"))
            ->where("agenda.profissional_id", $dados["profissional_id"])->find();
        } else {
            $resultados = $model->getAll($this->getIdEmpresa());
        }

        return $this->send($resultados , 200);
    }

    public function put()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new AgendaModel();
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
    
        unset($dados["profissional_id"]);
        $model->update($id, $dados);
    
        return $this->send(["m" => "Atualizado com sucesso"], 200);
    }
    
    public function delete()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        $model = new AgendaModel();
        $dados = $this->request->getJSON(true);
        $id = $dados['id'] ?? null;
    
        if (!$id && !isset($dados["profissional_id"])) {
            return $this->send(["erro" => "ID não informado"], 400);
        }
    
        $d = $model->find($id);
        if (!$d) {
            return $this->send(["erro" => "Cliente não encontrado"], 404);
        }
    
        return $this->send($model->delete($id), 200);
    }
    
    public function horariosDisponiveis()
    {
        if ($this->getIdEmpresa() == null && $this->getIdCliente() == null) {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }

        $dados = $this->request->getJSON(true);
        $profissionalId = $dados['profissional_id'] ?? null;
        $data = $dados['data'] ?? null;
        $duracaoDesejada = isset($dados['duracao']) ? (int)$dados['duracao'] : 30; // padrão: 30 min
        $apenasHorarioAtual = isset($dados['apenasHorarioAtual']) ? filter_var($dados['apenasHorarioAtual'], FILTER_VALIDATE_BOOLEAN) : false;

        if (!$profissionalId || !$data) {
            return $this->response->setJSON(["erro" => "Profissional ou data não informados."])->setStatusCode(400);
        }

        $model = new AgendaModel();
        $modelAgendamento = new AgendamentoModel();

        $agendamentos = $modelAgendamento->porProfissionalData($dados["profissional_id"], $data);
        
        $horariosDefinidos = $model
            ->where("profissional_id", $profissionalId)
            ->where("data", $data)
            ->find();

        $blocos = [];

        foreach ($horariosDefinidos as $horario) {
            $inicio = strtotime($horario['hora_inicio']);
            $fim = strtotime($horario['hora_fim']);

            while ($inicio < $fim) {
                $horaFormatada = date('H:i', $inicio);
                $blocos[] = $horaFormatada;
                $inicio = strtotime('+30 minutes', $inicio);
            }
        }

        // Eliminar blocos duplicados
        $blocos = array_values(array_unique($blocos));

        // Se for hoje e pediu apenas horários futuros, remove blocos anteriores à hora atual
        if ($apenasHorarioAtual && $data === date('Y-m-d')) {
            $horaAtual = strtotime(date('H:i'));
            $blocos = array_filter($blocos, function($bloco) use ($horaAtual) {
                return strtotime($bloco) >= $horaAtual;
            });
            $blocos = array_values($blocos); // reindexa
        }

        // Remover blocos ocupados conforme a duração de cada agendamento
        foreach ($agendamentos as $agendamento) {
            $inicioAgendamento = strtotime($agendamento['data_agendamento']);
            $duracao = (int) $agendamento['duracao'];
            $fimAgendamento = strtotime("+{$duracao} minutes", $inicioAgendamento);

            while ($inicioAgendamento < $fimAgendamento) {
                $hora = date('H:i', $inicioAgendamento);
                $blocos = array_filter($blocos, fn($bloco) => $bloco !== $hora);
                $inicioAgendamento = strtotime('+30 minutes', $inicioAgendamento);
            }
        }

        // Ordenar blocos restantes
        sort($blocos);
        $blocos = array_values($blocos); // reindexa

        // Agora, aplicar a lógica da duração desejada
        $blocosDisponiveis = [];
        $quantidadeBlocos = ceil($duracaoDesejada / 30);

        for ($i = 0; $i <= count($blocos) - $quantidadeBlocos; $i++) {
            $conjunto = array_slice($blocos, $i, $quantidadeBlocos);

            // Verifica se os blocos são contínuos
            $ehContiguo = true;
            for ($j = 1; $j < count($conjunto); $j++) {
                $t1 = strtotime($conjunto[$j - 1]);
                $t2 = strtotime($conjunto[$j]);
                if ($t2 !== strtotime('+30 minutes', $t1)) {
                    $ehContiguo = false;
                    break;
                }
            }

            if ($ehContiguo) {
                $blocosDisponiveis[] = $conjunto[0]; // adiciona o horário de início
            }
        }

        return $this->response->setJSON([
            "data" => $data,
            "duracao" => $duracaoDesejada,
            "horarios_disponiveis" => array_values($blocosDisponiveis),
        ]);
    }

    public function salvarLista()
    {
        if($this->getIdEmpresa() == null)
        {
            return $this->response->setJSON(["erro" => "Token inválido."])->setStatusCode(401);
        }
        
        $model = new AgendaModel();
        $dados = $this->request->getJSON(true);
    
        if (!isset($dados["listaDeDatas"]) || !isset($dados["listaDeHoras"])) {
            return $this->send(["erro" => "Lista não informada"], 400);
        }

        return $this->send($model->salvarLista($dados["profissional_id"], $this->getIdEmpresa(), $dados["listaDeDatas"], $dados["listaDeHoras"]), 200);
    }
}
