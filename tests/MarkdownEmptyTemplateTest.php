<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class MarkdownEmptyTemplateTest extends TestCase {
 public static function emptyCases(): array {return [[''],["\n"],[" \n\n"]];}
 #[DataProvider('emptyCases')]
 public function testEmptyTemplate(string $source): void {$file=tempnam(sys_get_temp_dir(),'fuel-md-');$old=\Config::get('parser.View_Markdown.allow_php',false);try{\Config::set('parser.View_Markdown.allow_php',false);file_put_contents($file,$source);$view=new \Parser\View_Markdown(null,[],false);self::assertSame('',trim((new ReflectionMethod($view,'process_file'))->invoke($view,$file)));}finally{\Config::set('parser.View_Markdown.allow_php',$old);unlink($file);}}
}
