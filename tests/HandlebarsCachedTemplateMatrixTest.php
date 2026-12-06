<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class HandlebarsCachedTemplateMatrixTest extends TestCase {
 public static function cases(): array {$r=[];foreach(['Alice','Bob','0','','é'] as $name)foreach([0,1,2,10,100] as $count)foreach([true,false] as $active)$r[]=[$name,$count,$active];return $r;}
 #[DataProvider('cases')]
 public function testCachedTemplate(string $name,int $count,bool $active): void {$dir=sys_get_temp_dir().'/fuel-hbs-'.bin2hex(random_bytes(8));mkdir($dir);$file=$dir.'/source.hbs';file_put_contents($file,'fixture');$hash=md5($file);$compiled=$dir.'/'.$hash[0].'/'.$hash[1].'/'.substr($hash,2).'.hbs';mkdir(dirname($compiled),0777,true);file_put_contents($compiled,'<?php return static fn($data) => json_encode($data);');$old=\Config::get('parser.View_Handlebars');try{\Config::set('parser.View_Handlebars.compile_dir',$dir);\Config::set('parser.View_Handlebars.force_compile',false);$data=['name'=>$name,'count'=>$count,'active'=>$active];$v=new \Parser\View_Handlebars(null,$data,false);self::assertSame($data,json_decode((new ReflectionMethod($v,'process_file'))->invoke($v,$file),true));}finally{\Config::set('parser.View_Handlebars',$old);unlink($compiled);rmdir(dirname($compiled));rmdir(dirname(dirname($compiled)));unlink($file);rmdir($dir);}}
}
