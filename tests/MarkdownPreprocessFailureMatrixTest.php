<?php
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
final class MarkdownPreprocessFailureMatrixTest extends TestCase {
    public static function cases(): array {
        $cases=[];
        foreach ([RuntimeException::class,LogicException::class,InvalidArgumentException::class,Error::class,TypeError::class] as $type) {
            foreach (range(1,10) as $i) { $cases[]=[$type,$i]; }
        }
        return $cases;
    }
    #[DataProvider('cases')]
    public function testBufferCleanup(string $type,int $i): void {
        $file=tempnam(sys_get_temp_dir(),'md');
        $level=ob_get_level();
        file_put_contents($file,'<?php echo "partial"; throw new \\'.$type.'('.var_export('failure '.$i,true).');');
        try {
            $method=new ReflectionMethod(\Parser\View_Markdown::class,'pre_process');
            try { $method->invoke(null,$file,'php',[]); self::fail('Expected exception'); }
            catch (Throwable $e) { self::assertSame($type,get_class($e)); self::assertSame('failure '.$i,$e->getMessage()); }
            self::assertSame($level,ob_get_level());
        } finally { while(ob_get_level()>$level) { ob_end_clean(); } unlink($file); }
    }
}
