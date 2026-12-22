<?php

declare(strict_types=1);

namespace App\Presentation\Error;

use Nette\Application\Attributes\Requires;
use Nette\Application\BadRequestException;
use Nette\Application\UI\Presenter;
use Tracy\ILogger;


final class ErrorPresenter extends Presenter
{
	public function __construct(
		private readonly ILogger $logger,
	) {
		parent::__construct();
	}


	#[Requires(forward: true)]
	public function renderDefault(\Throwable $exception): void
	{
		// Nette výjimku v produkci sama nezapisuje, to dělá až chybová stránka (4xx se nezapisují)
		if (!$exception instanceof BadRequestException) {
			$this->logger->log($exception, ILogger::EXCEPTION);
		}
		$this->template->code = $exception instanceof BadRequestException ? $exception->getCode() : 500;
	}
}
