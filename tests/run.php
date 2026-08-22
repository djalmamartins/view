<?php
declare(strict_types=1);
require dirname(__DIR__).'/vendor/autoload.php';
use MovesCode\View\Engine;use MovesCode\View\Theme;use MovesCode\View\Extension\Asset;use MovesCode\View\Extension\URI;
$root=sys_get_temp_dir().'/moves-view-'.bin2hex(random_bytes(4));mkdir($root.'/views',0777,true);mkdir($root.'/admin',0777,true);mkdir($root.'/theme',0777,true);mkdir($root.'/assets',0777,true);
file_put_contents($root.'/views/layout.php','<html><title><?=$this->e($title)?></title><?=$this->section("head")?><?=$this->section("content")?></html>');
file_put_contents($root.'/views/home.php','<?php $this->layout("layout",["title"=>$title]);$this->push("head") ?><meta><?php $this->end() ?><h1><?=$this->e($title)?></h1><?php $this->insert("part",["value"=>"OK"]) ?>');
file_put_contents($root.'/views/part.php','<b><?=$value?></b>');file_put_contents($root.'/views/data.php','<?=$global?>-<?=$local?>');file_put_contents($root.'/admin/page.php','ADMIN');file_put_contents($root.'/theme/page.php','THEME');file_put_contents($root.'/assets/app.css','x');
file_put_contents($root.'/views/sections.php','<?php $this->start("x") ?>B<?php $this->end();$this->unshift("x") ?>A<?php $this->end();$this->push("x") ?>C<?php $this->end() ?><?=$this->section("x")?>');
$e=new Engine($root.'/views');$e->share('global','G')->addData(['local'=>'L'],'data')->addFolder('admin',$root.'/admin')->registerFunction('upper','strtoupper')->loadExtensions([new Asset($root.'/assets','/assets'),new URI('/one/two')]);
$checks=['render'=>$e->render('home',['title'=>'<Moves>'])==='<html><title>&lt;Moves&gt;</title><meta><h1>&lt;Moves&gt;</h1><b>OK</b></html>','sections'=>$e->render('sections')==='ABC','folder'=>$e->render('admin::page')==='ADMIN','data'=>$e->render('data')==='G-L','exists'=>$e->exists('home')&&!$e->exists('missing'),'function'=>$e->make('home')->batch('moves','upper')==='MOVES','asset'=>str_starts_with($e->make('home')->asset('app.css'),'/assets/app.css?v='),'uri'=>$e->make('home')->uri(2)==='two','theme'=>Engine::fromTheme(Theme::hierarchy($root.'/missing',$root.'/theme'))->render('page')==='THEME','extension'=>$e->setFileExtension(null)->getFileExtension()===null];
foreach($checks as $name=>$ok)echo $name.': '.($ok?'OK':'FAIL').PHP_EOL;if(in_array(false,$checks,true))exit(1);
