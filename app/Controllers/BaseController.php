<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    protected $token;
    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);
        // Preload any models, libraries, etc, here.

        $encrypter = \Config\Services::encrypter();

        if ($this->request->getHeaderLine("Authorization") != null) {
            $this->token = json_decode($encrypter->decrypt(base64_decode($this->request->getHeaderLine("Authorization") ?? null)) ?? null, true);
        }
    }
    public function token()
    {
        return $this->token;
    }

    public function send($data, $status) 
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }
    
    public function getIdEmpresa()
    {
        return $this->token["empresa_id"] ?? null;
    }

    public function getIdCliente()
    {
        return $this->token["cliente_id"] ?? null; // TEMP dps remover o valor 1
    }
}
