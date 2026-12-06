<?php
use PHPUnit\Framework\TestCase;
final class ParserIncludeCoverageTest extends TestCase {
 public function testFactoryLoadsIncludeOnce(): void {
  $file=tempnam(sys_get_temp_dir(),'fuel-include-');
  $key='parser.'.\Parser\View::class.'.include';
  $old=\Config::get($key,[]);
  try {
   file_put_contents($file,'<?php $GLOBALS["fuel_parser_include_fixture"] = ($GLOBALS["fuel_parser_include_fixture"] ?? 0) + 1;');
   \Config::set($key,[$file]);
   \Parser\View::forge();
   \Parser\View::forge();
   self::assertSame(1,$GLOBALS['fuel_parser_include_fixture']);
  } finally {\Config::set($key,$old);unset($GLOBALS['fuel_parser_include_fixture']);unlink($file);}
 }
}
