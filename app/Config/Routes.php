<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// # API
$routes->options('/servico/(:any)', static function () {});
$routes->options('/servico/get/(:any)', static function () {});
$routes->post('/servico/put', 'ServicoController::put');
$routes->post('/servico/post', 'ServicoController::post');
$routes->get('/servico/getAll/(:num)', 'ServicoController::getAll/$1');
$routes->get('/servico/getAllCategoria/(:num)', 'ServicoController::getAllCategoria/$1');
$routes->delete('/servico/delete', 'ServicoController::delete');
$routes->get('/servico/get/(:num)', 'ServicoController::get/$1');

$routes->options('/empresa/(:any)', static function () {});
$routes->options('/empresa/get/(:any)', static function () {});
$routes->options('/empresa/auth', static function () {});
$routes->post('/empresa/create', 'EmpresaController::create');
$routes->post('/empresa/alterarSenha', 'EmpresaController::alterarSenha');
$routes->post('/empresa/put', 'EmpresaController::put');
$routes->post('/empresa/auth', 'EmpresaController::auth');
$routes->post('/empresa/idiomaPorIdProfissional', 'EmpresaController::idiomaPorIdProfissional');
$routes->get('/empresa/get/(:num)', 'EmpresaController::get/$1');

$routes->options('/profissional/(:any)', static function () {});
$routes->options('/profissional/get/(:any)', static function () {});
$routes->post('/profissional/put', 'ProfissionalController::put');
$routes->post('/profissional/post', 'ProfissionalController::post');
$routes->get('/profissional/getAll', 'ProfissionalController::getAll');
$routes->delete('/profissional/delete', 'ProfissionalController::delete');
$routes->get('/profissional/get/(:num)', 'ProfissionalController::get/$1');
$routes->post('/profissional/getWithServico/(:num)', 'ProfissionalController::getWithServico/$1');

//$routes->put('/cliente/put', 'ClienteController::put');
//$routes->delete('/cliente/delete', 'ClienteController::delete');
$routes->options('/cliente/(:any)', static function () {});
$routes->post('/cliente/post', 'ClienteController::post');
$routes->post('/cliente/auth', 'ClienteController::auth');
$routes->get('/cliente/get/(:num)', 'ClienteController::get/$1');

$routes->options('/contato/(:any)', static function () {});
$routes->post('/contato/inserir', 'ContatoController::inserir');
$routes->post('/contato/listar', 'ContatoController::listar');
$routes->post('/contato/editar', 'ContatoController::editar');

$routes->options('/agenda/(:any)', static function () {});
$routes->post('/agenda/put', 'AgendaController::put');
$routes->post('/agenda/post', 'AgendaController::post');
$routes->post('/agenda/getAll', 'AgendaController::getAll');
$routes->post('/agenda/salvarLista', 'AgendaController::salvarLista');
$routes->post('/agenda/clienteGetAll', 'AgendaController::clienteGetAll');
$routes->post('/agenda/delete', 'AgendaController::delete');
$routes->get('/agenda/calcular', 'AgendaController::calcular');
$routes->get('/agenda/get/(:num)', 'AgendaController::get/$1');
$routes->post('/agenda/horariosdisponiveis', 'AgendaController::horariosDisponiveis');

$routes->options('/agendamento/(:any)', static function () {});
$routes->post('/agendamento/porData', 'AgendamentoController::porData');
$routes->post('/agendamento/agendar', 'AgendamentoController::agendar');
$routes->post('/agendamento/porCliente', 'AgendamentoController::porCliente');
$routes->post('/agendamento/atualizarStatus', 'AgendamentoController::atualizarStatus');
$routes->post('/agendamento/agendarPorFuncionario', 'AgendamentoController::agendarPorFuncionario');
