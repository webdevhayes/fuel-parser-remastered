<?php
use PHPUnit\Framework\TestCase;
final class MarkdownFeatureCoverageTest extends TestCase {
 public function testMarkdownFeatures(): void {
 $parser=\Parser\View_Markdown::parser();
 $html=$parser->transform("# Heading\n\n**bold** and *italic*\n\n- one\n- two\n");
 self::assertStringContainsString('<h1>Heading</h1>',$html);
 self::assertStringContainsString('<strong>bold</strong>',$html);
 self::assertStringContainsString('<em>italic</em>',$html);
 self::assertStringContainsString('<li>one</li>',$html);
 }
}
