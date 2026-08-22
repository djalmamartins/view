<?php
declare(strict_types=1);
namespace MovesCode\View\Extension;
use MovesCode\View\Engine;
final class URI implements ExtensionInterface{public function __construct(private ?string $uri=null){}public function register(Engine $engine):void{$engine->registerFunction('uri',fn(?int $segment=null):string=>$this->get($segment));}public function get(?int $segment=null):string{$uri=$this->uri??(parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/');if($segment===null)return $uri;$parts=array_values(array_filter(explode('/',trim($uri,'/')),'strlen'));return $parts[$segment-1]??'';}}

