<?php
declare(strict_types=1);
namespace MovesCode\View\Exception;
use RuntimeException;
final class TemplateNotFound extends RuntimeException{public function __construct(public readonly string $template,public readonly array $paths){parent::__construct("Template not found: {$template}");}}

