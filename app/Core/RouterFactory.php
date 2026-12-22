<?php

declare(strict_types=1);

namespace App\Core;

use Nette\Application\Routers\RouteList;


final class RouterFactory
{
	public static function createRouter(): RouteList
	{
		$router = new RouteList;
		// tlačítka: POST /scenario/<id>
		$router->addRoute('scenario/<id [a-z0-9-]+>', 'Scenario:run');
		$router->addRoute('<presenter>/<action>[/<id>]', 'Home:default');
		return $router;
	}
}
