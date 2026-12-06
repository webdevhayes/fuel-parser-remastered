<?php
use PHPUnit\Framework\TestCase;
final class ParserMustacheConfigurationTest extends TestCase {
 public function testConfiguredParserReuse(): void {
  $property=new ReflectionProperty(\Parser\View_Mustache::class,'_parser');
  $old=$property->getValue();
  $fixture=new stdClass();
  try {$property->setValue(null,$fixture);self::assertSame($fixture,\Parser\View_Mustache::parser());}
  finally {$property->setValue(null,$old);}
 }
}
