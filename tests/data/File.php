<?php declare(strict_types=1);

namespace h4kuna\Fio\Test;

use Nette\Utils\FileSystem;

final class File
{

	private const ROOT = __DIR__ . '/tests/';


	public static function load(string $name): string
	{
		return FileSystem::read(self::ROOT . $name);
	}


	public static function save(string $name, string $content): void
	{
		FileSystem::write(self::ROOT . $name, $content);
	}

}
