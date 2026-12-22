<?php

declare(strict_types=1);

namespace App\Model;

use Nette\Utils\Finder;


/** Soubory v log/ (jen název, velikost a čas změny, obsah se nikam nevydává). */
final class LogOverview
{
	public function __construct(
		private readonly string $logDir,
	) {
	}


	/** @return list<array{name: string, size: int, modified: int}> */
	public function files(): array
	{
		if (!is_dir($this->logDir)) {
			return [];
		}

		$files = [];
		foreach (Finder::findFiles('*.log', 'exception--*.html')->in($this->logDir) as $file) {
			$files[] = ['name' => $file->getFilename(), 'size' => (int) $file->getSize(), 'modified' => (int) $file->getMTime()];
		}
		usort($files, static fn(array $a, array $b): int => $a['name'] <=> $b['name']);
		return $files;
	}
}
