<?php

namespace App;

use App\Auth\DatabaseAuthenticator;
use Framework\Core\ErrorHandler;
use Framework\DB\DefaultConventions;
use const VAII_DB_HOST;
use const VAII_DB_NAME;
use const VAII_DB_PASS;
use const VAII_DB_USER;

define('VAII_DB_HOST', getenv('DB_HOST') ?: 'db');
define('VAII_DB_NAME', getenv('MARIADB_DATABASE') ?: 'vaii');
define('VAII_DB_USER', getenv('MARIADB_USER') ?: 'vaii');
define('VAII_DB_PASS', getenv('MARIADB_PASSWORD'));

class Configuration
{
    public const DB_HOST = VAII_DB_HOST;
    public const DB_NAME = VAII_DB_NAME;

    public const DB_USER = VAII_DB_USER;
    public const DB_PASS = VAII_DB_PASS;
    public const DB_CONVENTIONS_CLASS = DefaultConventions::class;

    public const AUTH_CLASS = DatabaseAuthenticator::class;
    public const IDENTITY_SESSION_KEY = 'app_identity';
    public const LOGIN_URL = '?c=auth&a=login';

    public const ROOT_LAYOUT = 'root';

    public const SHOW_SQL_QUERY = false;
    public const SHOW_EXCEPTION_DETAILS = false;
    public const ERROR_HANDLER_CLASS = ErrorHandler::class;
}