<?php

namespace App\Container;
use Aura\SqlQuery\QueryFactory;
use League\Plates\Engine;
use DI\ContainerBuilder;
use Delight\Auth\Auth;
use App\Database\QueryBuilder;
use PDO;
use Psr\Container\ContainerInterface;


class ContainerFactory
{
    private static \DI\Container $container;

    public static function getContainer()
    {
        $builder = new ContainerBuilder();
        //конфиг тут
        $builder->addDefinitions([
            PDO::class => function () {
                $driver = "mysql";
                $host = "MySQL-8.0";
                $database_name = "app3";
                $username = "root";
                $password = "";

                return new PDO("$driver:host=$host;dbname=$database_name", $username, $password);
            },
            Auth::class => function(ContainerInterface $c) {
                return new Auth($c->get(PDO::class));
            },
            Engine::class => function() {
                return new Engine(__DIR__ . '/../Views');
            },
            QueryBuilder::class => function(ContainerInterface $c) {
                return new QueryBuilder(
                    $c->get(QueryFactory::class),
                    $c->get(PDO::class));
            }
        ]);
        self::$container = $builder->build();

        return self::$container;
    }
}

