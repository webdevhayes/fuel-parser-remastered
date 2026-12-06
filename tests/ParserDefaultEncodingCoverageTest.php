<?php
use PHPUnit\Framework\TestCase;
final class ParserDefaultEncodingCoverageTest extends TestCase {
 public function testConfiguredEncoding(): void {
 $key='parser.'.\Parser\View::class.'.auto_encode';$old=\Config::get($key);
 try {\Config::set($key,false);$view=\Parser\View::forge(null,['value'=>'<b>fixture</b>']);self::assertSame('<b>fixture</b>',$view->get('value'));}
 finally {\Config::set($key,$old);}
 }
}
