<?php
declare(strict_types=1);
namespace MovesCode\View\Extension;
use MovesCode\View\Engine;
final class Asset implements ExtensionInterface{public function __construct(private string $basePath,private string $baseUrl='',private bool $version=true){}public function register(Engine $engine):void{$engine->registerFunction('asset',fn(string $path):string=>$this->url($path));}public function url(string $path):string{$path=ltrim($path,'/');$url=rtrim($this->baseUrl,'/').'/'.$path;$file=rtrim($this->basePath,'/').'/'.$path;return $this->version&&is_file($file)?$url.'?v='.filemtime($file):$url;}}

