<?php namespace Config;
use CodeIgniter\Config\BaseConfig;

class Cors extends BaseConfig
{
    public array $default = [
        // Origens permitidas. Ex: localhost do Flutter Web.
        'allowedOrigins'         => ['*'],
        // Você pode usar '*' para permitir qualquer origem (não recomendado em produção).
        // 'allowedOrigins'       => ['*'],

        // Se enviar cookies/autenticação, habilite:
        'supportsCredentials'    => false,

        // Cabeçalhos que o cliente pode enviar (inclua Content-Type, Authorization, etc).
        'allowedHeaders'         => ['Origin', 'Content-Type', 'Accept', 'Authorization'],

        // Cabeçalhos expostos ao cliente (se necessário).
        'exposedHeaders'         => [],

        // Métodos HTTP permitidos:
        'allowedMethods'         => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
        
        // Cache do preflight (em segundos)
        'maxAge'                 => 0,
    ];
}
