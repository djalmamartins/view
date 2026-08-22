<?php
declare(strict_types=1);
namespace MovesCode\View;
use InvalidArgumentException;
use MovesCode\View\Exception\TemplateNotFound;
use MovesCode\View\Extension\ExtensionInterface;
final class Engine
{
 private array $folders=[],$functions=[],$shared=[],$assigned=[],$themes=[];
 public function __construct(private ?string $directory=null,private ?string $fileExtension='php'){}
 public static function fromTheme(Theme $theme,?string $extension='php'):self{$e=new self(null,$extension);$e->themes=$theme->directories();return $e;}
 public function setDirectory(?string $v):self{$this->directory=$v;return $this;} public function getDirectory():?string{return $this->directory;}
 public function setFileExtension(?string $v):self{$this->fileExtension=$v;return $this;} public function getFileExtension():?string{return $this->fileExtension;}
 public function addFolder(string $name,string $directory,bool $fallback=false):self{$this->folders[$name]=['directory'=>$directory,'fallback'=>$fallback];return $this;}
 public function removeFolder(string $name):self{unset($this->folders[$name]);return $this;} public function getFolders():array{return $this->folders;}
 public function addData(array $data,string|array|null $templates=null):self{if($templates===null){$this->shared=array_merge($this->shared,$data);return $this;}foreach((array)$templates as $name)$this->assigned[$name]=array_merge($this->assigned[$name]??[],$data);return $this;}
 public function share(string|array $key,mixed $value=null):self{return $this->addData(is_array($key)?$key:[$key=>$value]);}
 public function getData(?string $name=null):array{return $name===null?$this->shared:array_merge($this->shared,$this->assigned[$name]??[]);}
 public function registerFunction(string $name,callable $callback):self{$this->functions[$name]=$callback;return $this;} public function dropFunction(string $name):self{unset($this->functions[$name]);return $this;}
 public function getFunction(string $name):callable{if(!isset($this->functions[$name]))throw new InvalidArgumentException("Function not found: {$name}");return $this->functions[$name];}
 public function doesFunctionExist(string $name):bool{return isset($this->functions[$name]);}
 public function call(string $name,Template $template,array $args):mixed{return ($this->getFunction($name))(...$args);}
 public function loadExtension(ExtensionInterface $e):self{$e->register($this);return $this;} public function loadExtensions(array $items):self{foreach($items as $e)$this->loadExtension($e);return $this;}
 public function path(string $name):string{[$folder,$file]=$this->split($name);$suffix=$this->fileExtension===null?'':'.'.ltrim($this->fileExtension,'.');$file=ltrim(str_replace(['..','\\'],['','/'],$file),'/').$suffix;$paths=[];if($folder!==null){if(!isset($this->folders[$folder]))throw new TemplateNotFound($name,[]);$paths[]=rtrim($this->folders[$folder]['directory'],'/').'/'.$file;if($this->folders[$folder]['fallback']&&$this->directory)$paths[]=rtrim($this->directory,'/').'/'.$file;}elseif($this->themes!==[]){foreach($this->themes as $dir)$paths[]=rtrim($dir,'/').'/'.$file;}elseif($this->directory)$paths[]=rtrim($this->directory,'/').'/'.$file;foreach($paths as $path)if(is_file($path))return $path;throw new TemplateNotFound($name,$paths);}
 public function exists(string $name):bool{try{$this->path($name);return true;}catch(TemplateNotFound){return false;}}
 public function make(string $name,array $data=[]):Template{return new Template($this,$name,array_merge($this->getData($name),$data));}
 public function render(string $name,array $data=[]):string{return $this->make($name,$data)->render();}
 private function split(string $name):array{$p=explode('::',$name,2);return count($p)===2?[$p[0],$p[1]]:[null,$name];}
}
