<?php

namespace App\Models;

use CodeIgniter\Model;

class AgendaModel extends Model
{
    // Nome da tabela
    protected $table = 'agenda';
    
    // Chave primária
    protected $primaryKey = 'id';
    
    // Campos permitidos para inserção ou atualização
    protected $allowedFields = ['profissional_id', 'data', 'hora_inicio', 'hora_fim', 'empresa_id', 'data_criacao', 'data_alteracao', 'empresa_id'];

    public function getAllByProfissional($empresaId, $profissionalId)
    {
        return $this
            ->where('empresa_id', $empresaId)
            ->where('profissional_id', $profissionalId)
            ->findAll();
    }

    public function getAll($empresaId)
    {
        return $this
        ->select('agenda.*, profissional.nome AS profissional')
        ->join("profissional", "profissional.id = agenda.profissional_id")
//        ->join("servico", "servico.id = agenda.servico_id")
        ->find();
    }
/*
    public function salvarLista($profissional_id, $empresa_id, $listaDeDatas, $listaDeHoras)
    {
        $this->transStart();

        $estaDandoCerto = true;
        $dados = [];

        $diasQueJeExistem = $this->where('profissional_id', $profissional_id)
            ->where('empresa_id', $empresa_id)
            ->whereIn('data', $listaDeDatas)
            ->findAll();

        if (count($diasQueJeExistem) > 0) {

        }

        return $diasQueJeExistem;

        foreach ($listaDeDatas as $index => $data) {
            foreach ($listaDeHoras as $key => $value) {
                $insertData = [
                    'profissional_id' => $profissional_id,
                    'data' => $data,
                    'hora_inicio' => $value['inicio'],
                    'hora_fim' => $value['fim'],
                    'empresa_id' => $empresa_id,
                    'data_criacao' => $this->now(),
                ];
                $this->insert($insertData);
                $id = $this->insertID();
                
                $estaDandoCerto = $estaDandoCerto && $id > 0;

                if (!$estaDandoCerto) {
                    break;
                }
                $insertData['id'] = $id;
                $dados[] = $insertData;
            }
        }

        if ($estaDandoCerto) {
            $this->transCommit();
        } else {
            $this->transRollback();
        }

        return $dados;
    }
        */


    public function salvarLista($profissional_id, $empresa_id, $listaDeDatas, $listaDeHoras)
    {
        $this->transStart();

        $estaDandoCerto = true;
        $dadosInseridos = [];
        $dadosAtualizados = []; // New array to store updated data
        $conflitosEncontrados = [];

        // Fetch existing entries for the relevant professional, company, and dates
        $diasQueJaExistem = $this->where('profissional_id', $profissional_id)
            ->where('empresa_id', $empresa_id)
            ->whereIn('data', $listaDeDatas)
            ->findAll();

        // Organize existing data by date for easier lookup
        $existingSlotsByDate = [];
        foreach ($diasQueJaExistem as $existingSlot) {
            $existingSlotsByDate[$existingSlot['data']][] = $existingSlot; // Store the full slot data
        }

        foreach ($listaDeDatas as $data) {
            foreach ($listaDeHoras as $novaHora) {
                $novaHoraInicio = $novaHora['inicio'];
                $novaHoraFim = $novaHora['fim'];

                // Validate the new time slot's range (fim must be after inicio)
                if (strtotime($novaHoraFim) <= strtotime($novaHoraInicio)) {
                    $conflitosEncontrados[] = [
                        'data' => $data,
                        'novo_horario' => "{$novaHoraInicio}-{$novaHoraFim}",
                        'motivo' => 'A hora final é igual ou anterior à hora inicial para o novo registro.',
                    ];
                    continue; // Skip to the next new time slot
                }

                $foiMesclado = false;
                $temConflito = false;

                // Check for conflicts or merge opportunities with existing slots on this specific date
                if (isset($existingSlotsByDate[$data])) {
                    foreach ($existingSlotsByDate[$data] as &$existingSlot) { // Use reference for potential update
                        $existingHoraInicio = $existingSlot['hora_inicio'];
                        $existingHoraFim = $existingSlot['hora_fim'];

                        // 1. Check if the new slot completely encloses an existing slot (candidate for merge/update)
                        if ($novaHoraInicio <= $existingHoraInicio && $novaHoraFim >= $existingHoraFim) {
                            // The new slot completely covers or is larger than the existing one.
                            // We can update the existing slot to match the new one.
                            $updateData = [
                                'hora_inicio' => $novaHoraInicio,
                                'hora_fim' => $novaHoraFim,
                                'data_alteracao' => $this->now(),
                            ];
                            $this->update($existingSlot['id'], $updateData);

                            if ($this->db->affectedRows() > 0) {
                                $existingSlot['hora_inicio'] = $novaHoraInicio; // Update in memory for subsequent checks
                                $existingSlot['hora_fim'] = $novaHoraFim; // Update in memory for subsequent checks
                                $existingSlot['data_alteracao'] = $this->now();
                                $dadosAtualizados[] = $existingSlot;
                                $foiMesclado = true;
                                break; // Merged, no need to check other existing slots for this new time
                            } else {
                                $estaDandoCerto = false; // Update failed
                                $conflitosEncontrados[] = [
                                    'data' => $data,
                                    'novo_horario' => "{$novaHoraInicio}-{$novaHoraFim}",
                                    'horario_existente' => "{$existingHoraInicio}-{$existingHoraFim}",
                                    'motivo' => 'Falha ao atualizar o horário existente (mesclagem).',
                                ];
                                break 2; // Rollback entire transaction
                            }
                        }
                        // 2. Check for other types of overlap (partial overlap, existing containing new, new containing existing partially)
                        // If not completely enclosing and not already merged, check for other conflicts
                        else if ($novaHoraInicio < $existingHoraFim && $novaHoraFim > $existingHoraInicio) {
                            $temConflito = true;
                            $conflitosEncontrados[] = [
                                'data' => $data,
                                'novo_horario' => "{$novaHoraInicio}-{$novaHoraFim}",
                                'horario_existente' => "{$existingHoraInicio}-{$existingHoraFim}",
                                'motivo' => 'Conflito com horário já existente.',
                            ];
                            break; // Conflict found, no need to check other existing slots for this new time
                        }
                    }
                    // Reset reference after loop to avoid unintended side effects
                    unset($existingSlot);
                }

                // If no merge happened and no conflict found, then insert the new slot
                if (!$foiMesclado && !$temConflito) {
                    $insertData = [
                        'profissional_id' => $profissional_id,
                        'data' => $data,
                        'hora_inicio' => $novaHoraInicio,
                        'hora_fim' => $novaHoraFim,
                        'empresa_id' => $empresa_id,
                        'data_criacao' => $this->now(),
                    ];

                    $this->insert($insertData);
                    $id = $this->insertID();

                    if ($id > 0) {
                        $insertData['id'] = $id;
                        $dadosInseridos[] = $insertData;
                        // Add the newly inserted slot to existingSlotsByDate for subsequent checks within the same transaction
                        $existingSlotsByDate[$data][] = $insertData;
                    } else {
                        $estaDandoCerto = false;
                        break 2; // Break out of both loops if an insert fails
                    }
                }
            }
        }

        if ($estaDandoCerto) {
            $this->transCommit();
        } else {
            $this->transRollback();
        }

        return [
            'success' => $estaDandoCerto,
            'inserted_data' => $dadosInseridos,
            'updated_data' => $dadosAtualizados, // Include updated data in the response
            'conflicts' => $conflitosEncontrados,
        ];
    }
}
