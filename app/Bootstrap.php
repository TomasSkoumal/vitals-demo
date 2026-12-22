<?php

declare(strict_types=1);

namespace App;

use Nette\Bootstrap\Configurator;


final class Bootstrap
{
	public static function boot(): Configurator
	{
		$appDir = dirname(__DIR__);
		$configurator = new Configurator;

		// Vždy produkční režim: jen v něm Tracy zapisuje i výjimky z webu do log/ (ve vývojovém je ukáže jen na obrazovce).
		// Tahle aplikace existuje proto, aby logy vznikaly, takže se debug režim nikdy nezapíná.
		$configurator->setDebugMode(false);
		$configurator->setTimeZone('Europe/Prague');
		$configurator->setTempDirectory($appDir . '/temp');
		$configurator->enableTracy($appDir . '/log');

		$configurator->createRobotLoader()
			->addDirectory(__DIR__)
			->register();

		$configurator->addConfig($appDir . '/config/common.neon');
		if (is_file($appDir . '/config/local.neon')) {
			$configurator->addConfig($appDir . '/config/local.neon');
		}

		return $configurator;
	}


	public static function bootCli(): Configurator
	{
		// Bez REMOTE_ADDR / SERVER_NAME sahají Nette a Tracy po php_uname(); hodnoty jsou jen zástupné.
		$_SERVER['REMOTE_ADDR'] ??= '0.0.0.0';
		$_SERVER['SERVER_NAME'] ??= 'cli';

		return self::boot();
	}
}
