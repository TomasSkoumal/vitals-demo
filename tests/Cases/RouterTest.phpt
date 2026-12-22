<?php

declare(strict_types=1);

use App\Core\RouterFactory;
use Nette\Http\UrlScript;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';

$router = RouterFactory::createRouter();
$match = static fn(string $path): ?array => $router->match(new Nette\Http\Request(new UrlScript("https://example.test$path", '/')));

Assert::same('Scenario', $match('/scenario/error-log')['presenter']);
Assert::same('error-log', $match('/scenario/error-log')['id']);
Assert::same('Home', $match('/')['presenter']);
// soubory z log/ nejsou nikdy pod žádnou routou
Assert::null($match('/log/vitals-status.json'));
