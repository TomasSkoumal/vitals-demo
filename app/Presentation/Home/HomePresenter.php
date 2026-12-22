<?php

declare(strict_types=1);

namespace App\Presentation\Home;

use App\Model\LogOverview;
use App\Model\ScenarioCatalog;
use Nette\Application\UI\Presenter;


final class HomePresenter extends Presenter
{
	public function __construct(
		private readonly ScenarioCatalog $catalog,
		private readonly LogOverview $logs,
	) {
		parent::__construct();
	}


	public function renderDefault(?string $done = null): void
	{
		$this->template->scenarios = $this->catalog->all();
		// hodnota z URL se do stránky dostane jen jako scénář z katalogu (a ten je pevný)
		$this->template->done = $done !== null ? $this->catalog->find($done) : null;
		$this->template->logFiles = $this->logs->files();
	}
}
