<?php
use PHPUnit\Framework\TestCase;
final class ParserArrayMappingCoverageTest extends TestCase {
 public function testArrayExtensionMapping(): void {
  $file=tempnam(sys_get_temp_dir(),'fuel-parser-');
  $path=$file.'.md';rename($file,$path);file_put_contents($path,'# Fixture');
  $old=\Config::get('parser.extensions.md');
  try {
   \Config::set('parser.extensions.md',['class'=>\Parser\View_Markdown::class,'extension'=>'md']);
   $view=\Parser\View::forge($path);
   self::assertInstanceOf(\Parser\View_Markdown::class,$view);
   self::assertStringContainsString('<h1>Fixture</h1>',$view->render());
  } finally {\Config::set('parser.extensions.md',$old);unlink($path);}
 }
}
