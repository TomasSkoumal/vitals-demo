<?php

declare(strict_types=1);

namespace App\Model;


final readonly class Scenario
{
	public function __construct(
		public string $id,
		public string $title,
		public string $description,
		/** Soubor v log/, do kterého scénář zapíše (předpona, exception.log zapisuje navíc exception--*.html). */
		public string $logFile,
		/** true = scénář končí nezachycenou výjimkou (návštěvník dostane stránku s chybou 500). */
		public bool $throws,
	) {
	}
}
