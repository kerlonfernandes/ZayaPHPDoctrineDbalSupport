<?php

/**
 * Doctrine Migrations CLI bootstrap.
 * Carrega constantes da app (`DB_*` via autoload Composer) e devolve `DependencyFactory`.
 *
 * Usa {@see Database::connection()} (DBAL). Por baixo: PDO ou ext nativa do driver em `DB_DRIVER`. As classes em
 * `migrations/` devem versionar esquema com SQL ou API de Schema DBAL — **não** ORM (EntityManager / entidades).
 *
 * Instalado em `config/cli-config.php` pelo pacote doctrine-stack (`lib.conf` → copy).
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Database\Database;
use Doctrine\Migrations\Configuration\Connection\ExistingConnection;
use Doctrine\Migrations\Configuration\Migration\ConfigurationFileWithFallback;
use Doctrine\Migrations\DependencyFactory;

if (!defined('DB_NAME')) {
    throw new RuntimeException('Database constants not defined. Check app/Configurations/Config.php and env.');
}

$connection = Database::connection();

$configLoader = new ConfigurationFileWithFallback(dirname(__DIR__) . '/config/migrations.php');
$connectionLoader = new ExistingConnection($connection);

return DependencyFactory::fromConnection($configLoader, $connectionLoader);
