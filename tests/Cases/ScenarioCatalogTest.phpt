<?php

declare(strict_types=1);

use App\Model\ScenarioCatalog;
use Tester\Assert;

require __DIR__ . '/../bootstrap.php';

$catalog = new ScenarioCatalog;

Assert::same(
	['exception', 'numbered', 'chain', 'warning', 'warning-log', 'error-log', 'injection'],
	array_keys($catalog->all()),
);
Assert::null($catalog->find('neexistuje'));

// scénáře s $throws vyhodí výjimku, ostatní ne (ty zapisují do log/ přes Tracy, což tady není zapnuté)
foreach ($catalog->all() as $scenario) {
	Assert::same($scenario->id, $catalog->find($scenario->id)?->id);
	Assert::match('#^[a-z-]+\.log$#', $scenario->logFile);
}

Assert::exception(fn() => $catalog->run($catalog->find('exception')), RuntimeException::class, 'Demo: nezachycená výjimka');

// číslo objednávky se mění, ale třída a zbytek zprávy zůstávají
$messages = [];
for ($i = 0; $i < 5; $i++) {
	try {
		$catalog->run($catalog->find('numbered'));
	} catch (RuntimeException $e) {
		Assert::match('#^Demo: objednávku č\. \d{4,5} nelze zpracovat$#', $e->getMessage());
		$messages[$e->getMessage()] = true;
	}
}
Assert::true(count($messages) > 1);

try {
	$catalog->run($catalog->find('chain'));
	Assert::fail('chain má vyhodit výjimku');
} catch (LogicException $e) {
	Assert::same(InvalidArgumentException::class, $e->getPrevious()::class);
	Assert::same(DomainException::class, $e->getPrevious()->getPrevious()::class);
}
