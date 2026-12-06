<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
final class ParserMustacheOptionsMatrixTest extends TestCase {
 public static function options(): array {return [[[]],[['partials'=>['item'=>'fixture']]],[['helpers'=>['name'=>'fixture']]],[['charset'=>'ISO-8859-1']]];}
 #[DataProvider('options')]
 #[RunInSeparateProcess]
 #[PreserveGlobalState(false)]
 public function testOptions(array $options): void {
 if(!class_exists('Mustache_Engine')){class_alias(MustacheOptionsEngineFixture::class,'Mustache_Engine');}
 $key='parser.View_Mustache.environment';$old=\Config::get($key);$p=new ReflectionProperty(\Parser\View_Mustache::class,'_parser');$previous=$p->getValue();
 try{\Config::set($key,$options+['cache_dir'=>false]);$p->setValue(null,null);$engine=\Parser\View_Mustache::parser();self::assertSame($engine,\Parser\View_Mustache::parser());if($engine instanceof MustacheOptionsEngineFixture){foreach($options as $k=>$v)self::assertSame($v,$engine->options[$k]);}}
 finally{\Config::set($key,$old);$p->setValue(null,$previous);}
 }
}
final class MustacheOptionsEngineFixture {public function __construct(public array $options){}}
