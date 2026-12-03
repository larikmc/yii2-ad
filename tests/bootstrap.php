<?php

declare(strict_types=1);

use larikmc\ad\Bootstrap;
use yii\console\Application;
use yii\console\controllers\MigrateController;

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/vendor/yiisoft/yii2/Yii.php';

$app = new Application([
    'id' => 'yii2-ad-bootstrap-test',
    'basePath' => __DIR__,
]);
$bootstrap = new Bootstrap();
$namespace = 'larikmc\ad\migrations';

$cases = [
    'missing controller' => [
        'input' => [],
        'class' => MigrateController::class,
        'namespaces' => [$namespace],
    ],
    'class-string controller' => [
        'input' => ['migrate' => MigrateController::class],
        'class' => MigrateController::class,
        'namespaces' => [$namespace],
    ],
    'array controller' => [
        'input' => [
            'migrate' => [
                'class' => MigrateController::class,
                'migrationNamespaces' => ['app\migrations'],
            ],
        ],
        'class' => MigrateController::class,
        'namespaces' => ['app\migrations', $namespace],
    ],
];

foreach ($cases as $name => $case) {
    $app->controllerMap = $case['input'];
    $bootstrap->bootstrap($app);
    $bootstrap->bootstrap($app);

    $actual = $app->controllerMap['migrate'] ?? null;
    if (!is_array($actual)) {
        throw new RuntimeException($name . ': migrate controller was not normalized to an array.');
    }
    if (($actual['class'] ?? null) !== $case['class']) {
        throw new RuntimeException($name . ': migrate controller class was not preserved.');
    }
    if (($actual['migrationNamespaces'] ?? null) !== $case['namespaces']) {
        throw new RuntimeException($name . ': migration namespaces are incorrect or duplicated.');
    }
}

echo "Bootstrap migration registration tests passed.\n";
