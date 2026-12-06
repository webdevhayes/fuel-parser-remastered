<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class MarkdownBufferRecoveryTest extends TestCase {
 public static function cases(): array {$r=[];foreach(['Error','TypeError','ValueError','RuntimeException','LogicException'] as $type)foreach(['alpha','beta','gamma','delta','epsilon'] as $message)foreach([false,true] as $output)$r[]=[$type,$message,$output];return $r;}
 #[DataProvider('cases')]
 public function testRecovery(string $type,string $message,bool $output): void {
 $file=tempnam(sys_get_temp_dir(),'fuel-md-');$level=ob_get_level();
 file_put_contents($file,'<?php '.($output?'echo "partial"; ':'').'throw new \\'.$type.'('.var_export($message,true).');');
 try{try{(new ReflectionMethod(\Parser\View_Markdown::class,'pre_process'))->invoke(null,$file,'php',[]);self::fail('Expected throwable');}catch(\Throwable $e){self::assertInstanceOf($type,$e);self::assertSame($message,$e->getMessage());self::assertSame($level,ob_get_level());}}
 finally{while(ob_get_level()>$level)ob_end_clean();unlink($file);}
 }
}
