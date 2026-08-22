<?php
declare(strict_types=1);
namespace MovesCode\View;
use InvalidArgumentException;
final class Theme{public function __construct(private array $directories){if($directories===[])throw new InvalidArgumentException('A theme needs at least one directory.');}public static function hierarchy(string ...$directories):self{return new self($directories);}public function directories():array{return $this->directories;}}

