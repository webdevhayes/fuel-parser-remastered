<?php
use PHPUnit\Framework\TestCase;
final class ParserFactoryCoverageTest extends TestCase {
 public function testFactoryWithoutTemplate(): void {
  $view=\Parser\View::forge(null,['name'=>'Alice'],false);
  self::assertInstanceOf(\Parser\View::class,$view);
  self::assertSame('Alice',$view->get('name'));
 }
}
