<?php
use PHPUnit\Framework\TestCase;
final class ParserExtensionCoverageTest extends TestCase {
 public function testConfiguredExtension(): void {
  $file=tempnam(sys_get_temp_dir(),'fuel-parser-');
  $path=$file.'.md';
  rename($file,$path);
  file_put_contents($path,'# Example');
  $old=\Config::get('parser.extensions.md');
  try {
   \Config::set('parser.extensions.md',\Parser\View_Markdown::class);
   $view=\Parser\View::forge($path,[],false);
   self::assertInstanceOf(\Parser\View_Markdown::class,$view);
   self::assertStringContainsString('<h1>Example</h1>',$view->render());
  } finally {
   \Config::set('parser.extensions.md',$old);
   unlink($path);
  }
 }
}
