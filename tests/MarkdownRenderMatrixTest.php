<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class MarkdownRenderMatrixTest extends TestCase {
 public static function templates(): array {return [['# Title','<h1>Title</h1>'],['## Subtitle','<h2>Subtitle</h2>'],['**bold**','<strong>bold</strong>'],['*italic*','<em>italic</em>'],['[Example](https://example.com)','href="https://example.com"'],[chr(96).'code'.chr(96),'<code>code</code>'],["- first\n- second",'<li>second</li>'],["> quote",'<blockquote>'],["1. first\n2. second",'<ol>'],['plain text','<p>plain text</p>']];}
 #[DataProvider('templates')]
 public function testRender(string $source,string $expected): void {$file=tempnam(sys_get_temp_dir(),'fuel-md');$old=\Config::get('parser.View_Markdown.allow_php',false);try{\Config::set('parser.View_Markdown.allow_php',false);file_put_contents($file,$source);$view=new \Parser\View_Markdown(null,[],false);$html=(new ReflectionMethod($view,'process_file'))->invoke($view,$file);self::assertStringContainsString($expected,$html);}finally{\Config::set('parser.View_Markdown.allow_php',$old);unlink($file);}}
}
