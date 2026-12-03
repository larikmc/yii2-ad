<?php

namespace larikmc\ad;

use yii\base\Application;
use yii\base\BootstrapInterface;
use yii\console\Application as ConsoleApplication;
use yii\console\controllers\MigrateController;

class Bootstrap implements BootstrapInterface
{
    /**
     * @param Application $app
     */
    public function bootstrap($app)
    {
        if (!$app instanceof ConsoleApplication) {
            return;
        }

        $config = $app->controllerMap['migrate'] ?? null;

        if (is_string($config)) {
            $config = ['class' => $config];
        } elseif (!is_array($config)) {
            $config = ['class' => MigrateController::class];
        } elseif (!isset($config['class']) && !isset($config['__class'])) {
            $config['class'] = MigrateController::class;
        }

        $namespaces = $config['migrationNamespaces'] ?? [];
        if (!is_array($namespaces)) {
            $namespaces = [$namespaces];
        }

        $namespace = 'larikmc\ad\migrations';
        if (!in_array($namespace, $namespaces, true)) {
            $namespaces[] = $namespace;
        }

        $config['migrationNamespaces'] = $namespaces;
        $app->controllerMap['migrate'] = $config;
    }
}
