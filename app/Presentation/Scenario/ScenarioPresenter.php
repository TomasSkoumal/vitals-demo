<?php

declare(strict_types=1);

namespace App\Presentation\Scenario;

use App\Model\ScenarioCatalog;
use Nette\Application\Attributes\Requires;
use Nette\Application\BadRequestException;
use Nette\Application\UI\Presenter;


final class ScenarioPresenter extends Presenter
{
	public function __construct(
		private readonly ScenarioCatalog $catalog,
	) {
		parent::__construct();
	}


	#[Requires(methods: 'POST')]
	public function actionRun(string $id): void
	{
		$scenario = $this->catalog->find($id) ?? throw new BadRequestException('Neznámý scénář', 404);
		$this->catalog->run($scenario);
		$this->redirect('Home:default', ['done' => $scenario->id]);
	}
}
