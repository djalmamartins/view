<?php
declare(strict_types=1);
namespace MovesCode\View;
use LogicException;
use Throwable;
final class Template
{
 private array $sections=[],$layoutData=[];private ?string $active=null,$layout=null;private string $mode='replace';
 public function __construct(private Engine $engine,private string $name,private array $data=[]){}
 public function __toString():string{try{return $this->render();}catch(Throwable){return '';}}
 public function data(?array $data=null):array|self{if($data===null)return $this->data;$this->data=array_merge($this->data,$data);return $this;}
 public function exists():bool{return $this->engine->exists($this->name);} public function path():string{return $this->engine->path($this->name);}
 public function render(array $data=[]):string{$this->data=array_merge($this->data,$data);$level=ob_get_level();ob_start();try{(function(string $__path):void{extract($this->data,EXTR_SKIP);include $__path;})->call($this,$this->path());$content=(string)ob_get_clean();if($this->active!==null)throw new LogicException('A section was not closed.');if($this->layout!==null){$layout=$this->engine->make($this->layout,$this->layoutData);$layout->sections=array_merge($this->sections,['content'=>$content]);return $layout->render();}return $content;}catch(Throwable $e){while(ob_get_level()>$level)ob_end_clean();throw $e;}}
 public function layout(string $name,array $data=[]):void{$this->layout=$name;$this->layoutData=$data;}
 public function start(string $name):void{if($name==='content')throw new LogicException('The section content is reserved.');if($this->active!==null)throw new LogicException('Sections cannot be nested.');$this->active=$name;ob_start();}
 public function push(string $name):void{$this->mode='append';$this->start($name);} public function unshift(string $name):void{$this->mode='prepend';$this->start($name);}
 public function stop():void{if($this->active===null)throw new LogicException('Start a section first.');$v=(string)ob_get_clean();$old=$this->sections[$this->active]??'';$this->sections[$this->active]=match($this->mode){'append'=>$old.$v,'prepend'=>$v.$old,default=>$v};$this->active=null;$this->mode='replace';}
 public function end():void{$this->stop();} public function section(string $name,?string $default=null):?string{return $this->sections[$name]??$default;}
 public function fetch(string $name,array $data=[]):string{return $this->engine->render($name,array_merge($this->data,$data));} public function insert(string $name,array $data=[]):void{echo $this->fetch($name,$data);}
 public function batch(mixed $v,string $functions):mixed{foreach(explode('|',$functions) as $fn)$v=$this->engine->doesFunctionExist($fn)?$this->__call($fn,[$v]):(is_callable($fn)?$fn($v):throw new LogicException("Function not found: {$fn}"));return $v;}
 public function escape(mixed $v,?string $functions=null):string{if($functions)$v=$this->batch($v,$functions);return htmlspecialchars((string)($v??''),ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');} public function e(mixed $v,?string $functions=null):string{return $this->escape($v,$functions);}
 public function __call(string $name,array $args):mixed{return $this->engine->call($name,$this,$args);}
}
