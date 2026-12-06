<?php
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class ParserAdapterLifecycleCoverageTest extends TestCase
{
    protected function setUp(): void
    {
        require __DIR__.'/fixtures/ParserLifecycleEngines.php';
        \Config::set('parser',[]);
    }
    private function process($view,string $file): string
    {
        return (new ReflectionMethod($view,'process_file'))->invoke($view,$file);
    }
    private function failing($view,string $file,string $message): void
    {
        $before=ob_get_level();
        ob_start();
        try { $this->process($view,$file); self::fail('Engine failure must be rethrown.'); }
        catch(RuntimeException $exception) { self::assertSame($message,$exception->getMessage()); }
        finally { while(ob_get_level()>$before) { ob_end_clean(); } }
        self::assertSame($before,ob_get_level());
    }
    private function twig(bool $modern,bool $simple=false): void
    {
        require __DIR__.'/fixtures/ParserLifecycleTwigBase.php';
        require __DIR__.'/fixtures/'.($modern?'ParserLifecycleTwigModern.php':'ParserLifecycleTwigLegacy.php');
        if($simple) { require __DIR__.'/fixtures/ParserLifecycleTwigSimpleFunction.php'; }
        \Config::set('parser.View_Twig',['extensions'=>[ParserLifecycleTwigExtension::class], 'environment'=>['strict_variables'=>true], 'views_paths'=>['/application/views'], 'delimiters'=>['tag_block'=>['left'=>'[%','right'=>'%]'],'tag_variable'=>['left'=>'[[','right'=>']]'],'tag_comment'=>['left'=>'[#','right'=>'#]']]]);
    }

    public function testSmartyConfiguresDirectoriesFiltersPluginsAndRenders(): void
    {
        \Config::set('parser.View_Smarty',['environment'=>['template_dir'=>'templates','compile_dir'=>'compiled','config_dir'=>'settings','cache_dir'=>'cache','plugins_dir'=>['plugins'],'caching'=>true,'cache_lifetime'=>60,'force_compile'=>true,'compile_check'=>false,'debugging'=>true,'autoload_filters'=>['output'=>['trim']],'default_modifiers'=>['escape']], 'delimiters'=>['left'=>'[[','right'=>']]'], 'extensions'=>[\Parser\Smarty_Fuel_Extension::class]]);
        $engine=\Parser\View_Smarty::parser();
        self::assertSame('templates',$engine->settings['template_dir']);
        self::assertSame('compiled',$engine->settings['compile_dir']);
        self::assertSame('settings',$engine->settings['config_dir']);
        self::assertSame('cache',$engine->settings['cache_dir']);
        self::assertSame(['plugins'],$engine->settings['plugins_dir']);
        self::assertTrue($engine->settings['caching']);
        self::assertSame(60,$engine->settings['cache_lifetime']);
        self::assertTrue($engine->settings['force_compile']);
        self::assertFalse($engine->settings['compile_check']);
        self::assertTrue($engine->settings['debugging']);
        self::assertSame('[[',$engine->settings['left_delimiter']);
        self::assertSame(']]',$engine->settings['right_delimiter']);
        self::assertSame(['output'=>['trim']],$engine->settings['autoload_filters']);
        self::assertSame(['escape'],$engine->settings['default_modifiers']);
        self::assertArrayHasKey('form_input',$engine->plugins);
        self::assertSame($engine,\Parser\View_Smarty::parser());
        $view=new \Parser\View_Smarty(null,['name'=>'Ada'],false);
        self::assertSame('smarty:Ada',$this->process($view,'profile.smarty'));
        self::assertSame(['profile.smarty'],$engine->files);
        self::assertSame('Ada',$engine->assigned['name']);
        $engine->fail=true;
        $this->failing($view,'broken.smarty','Smarty boundary failure');
    }

    public function testDwooConfiguresCompilerSecurityAndRenders(): void
    {
        \Config::set('parser.View_Dwoo',['environment'=>['cache_time'=>90,'cache_dir'=>'cache','compile_dir'=>'compiled','autoescape'=>true,'allow_spaces'=>true,'nested_comments'=>true,'allow_php_tags'=>0,'allow_php_func'=>['strlen']], 'delimiters'=>['left'=>'[[','right'=>']]']]);
        $engine=\Parser\View_Dwoo::parser();
        self::assertSame(90,$engine->settings['cache_time']);
        self::assertSame('cache',$engine->settings['cache_dir']);
        self::assertSame('compiled',$engine->settings['compile_dir']);
        self::assertSame(['php'=>0,'functions'=>['strlen']],$engine->settings['security']->settings);
        $compiler=(new ReflectionProperty(\Parser\View_Dwoo::class,'_parser_compiler'))->getValue();
        self::assertSame(['escape'=>true,'spaces'=>true,'comments'=>true,'delimiters'=>['[[',']]']],$compiler->settings);
        self::assertSame($engine,\Parser\View_Dwoo::parser());
        $view=new \Parser\View_Dwoo(null,['name'=>'Ada'],false);
        self::assertSame('dwoo:Ada',$this->process($view,'profile.tpl'));
        self::assertSame('profile.tpl',$engine->renders[0][0]);
        $engine->fail=true;
        $this->failing($view,'broken.tpl','Dwoo boundary failure');
    }

    public function testPhptalConfiguresEncodingModeRepositoryAndRenders(): void
    {
        \Config::set('parser.View_Phptal',['encoding'=>'ISO-8859-1','output_mode'=>'PHPTAL::HTML5','template_repository'=>'templates','cache_dir'=>'cache','cache_lifetime'=>90,'force_reparse'=>true]);
        $engine=\Parser\View_Phptal::parser();
        self::assertSame(['encoding'=>'ISO-8859-1','output'=>2,'repository'=>'templates','cache'=>'cache','lifetime'=>90,'reparse'=>true],$engine->settings);
        self::assertSame($engine,\Parser\View_Phptal::parser());
        $view=new \Parser\View_Phptal(null,['name'=>'Ada'],false);
        self::assertSame('phptal:Ada',$this->process($view,'profile.phptal'));
        self::assertSame('profile.phptal',$engine->template);
        $engine->fail=true;
        $this->failing($view,'broken.phptal','Phptal boundary failure');
    }

    public function testHamlCachesCompiledPhpAndExecutesWithViewData(): void
    {
        \Config::set('parser.View_Haml.cache_dir',FUEL_TEST_TMP.'tmp/haml/');
        $compiled=FUEL_TEST_TMP.'tmp/haml-compiled.php';
        file_put_contents($compiled,'<p><?= $name ?></p>');
        HamlParser::$compiled=$compiled;
        $view=new \Parser\View_Haml(null,['name'=>'Ada'],false);
        self::assertSame('<p>Ada</p>',$this->process($view,'profile.haml'));
        self::assertSame('<p>Ada</p>',$this->process($view,'profile.haml'));
        $engine=\Parser\View_Haml::parser();
        self::assertCount(2,$engine->parses);
        self::assertSame('profile.haml',$engine->parses[0][0]);
        self::assertDirectoryExists($engine->parses[0][1]);
        self::assertSame($engine,\Parser\View_Haml::parser());
    }

    public function testLexInitializesEngineAndForwardsNoparseAndFailures(): void
    {
        $file=FUEL_TEST_TMP.'tmp/profile.lex';
        file_put_contents($file,'{{ name }}');
        $engine=\Parser\View_Lex::parser();
        self::assertSame($engine,\Parser\View_Lex::parser());
        \Parser\View_Lex::injectNoparse('literal {{ text }}');
        self::assertSame(['literal {{ text }}'],\Lex\Parser::$noparse);
        $view=new \Parser\View_Lex(null,['name'=>'Ada'],false);
        self::assertSame('lex:Ada',$this->process($view,$file));
        self::assertSame('.',$engine->calls['glue']);
        $engine->fail=true;
        $this->failing($view,$file,'Lex boundary failure');
    }

    #[DataProvider('twigVersions')]
    public function testTwigBuildsLoaderLexerGlobalsAndVersionSpecificTemplateCall(bool $modern): void
    {
        $this->twig($modern);
        $view=new \Parser\View_Twig(null,['name'=>'Ada'],false);
        $view::set_global('site','Fuel',false);
        self::assertSame('twig:Ada:Fuel',$this->process($view,'/templates/profile.twig'));
        $engine=\Parser\View_Twig::parser();
        self::assertSame(['/templates','/application/views'],$engine->loader->paths);
        self::assertSame(['strict_variables'=>true],$engine->options);
        self::assertInstanceOf(ParserLifecycleTwigExtension::class,$engine->extensions[0]);
        self::assertSame(['[[',']]'],$engine->lexer->options['tag_variable']);
        self::assertSame(['[%','%]'],$engine->lexer->options['tag_block']);
        self::assertSame(['[#','#]'],$engine->lexer->options['tag_comment']);
        self::assertSame($modern ? ['compiled-profile.twig','profile.twig'] : ['profile.twig'],$engine->loads[0]);
        ParserLifecycleTwigEngine::$fail=true;
        $this->failing($view,'/templates/broken.twig','Twig boundary failure');
    }
    public static function twigVersions(): array { return [[true],[false]]; }

    public function testTwigWithoutGlobalsOrConfiguredSearchPathsUsesApplicationViews(): void
    {
        $this->twig(true);
        \Config::set('parser.View_Twig.views_paths',null);
        $view=new \Parser\View_Twig(null,['name'=>'Ada'],false);
        self::assertSame('twig:Ada:none',$this->process($view,'/templates/profile.twig'));
        self::assertContains(APPPATH.'views',\Parser\View_Twig::parser()->loader->paths);
    }

    public function testHamlTwigRegistersItsEnvironmentAndRenders(): void
    {
        $this->twig(false);
        require __DIR__.'/fixtures/ParserLifecycleMtHaml.php';
        $include=FUEL_TEST_TMP.'tmp/mthaml-include.php';
        file_put_contents($include,'<?php $GLOBALS["parser_mthaml_include"]=true;');
        \Config::set('parser.View_Twig.include',[$include]);
        \Config::set('parser.View_HamlTwig.environment',['enable_escaper'=>true]);
        $view=new \Parser\View_HamlTwig(null,['name'=>'Ada'],false);
        self::assertSame('hamltwig:Ada',$this->process($view,'/templates/profile.haml'));
        $engine=\Parser\View_HamlTwig::parser();
        self::assertInstanceOf(\MtHaml\Support\Twig\Loader::class,$engine->loader);
        self::assertSame('twig',$engine->loader->environment->target);
        self::assertSame(['enable_escaper'=>true],$engine->loader->environment->options);
        self::assertTrue($GLOBALS['parser_mthaml_include']);
        self::assertSame(1,\MtHaml\Autoloader::$registrations);
        $view::set_global('site','Fuel',false);
        self::assertSame('hamltwig:Ada',$this->process($view,'/templates/profile.haml'));
        ParserLifecycleTwigEngine::$fail=true;
        $this->failing($view,'/templates/broken.haml','Twig boundary failure');
    }

    public function testJadeEverzetBuildsVisitorsFiltersCacheAndExecutesCompiledPhp(): void
    {
        require __DIR__.'/fixtures/ParserLifecycleJadeEverzet.php';
        \Config::set('parser.View_Jade.cache_dir',FUEL_TEST_TMP.'tmp/jade/');
        $compiled=FUEL_TEST_TMP.'tmp/jade-compiled.php';
        file_put_contents($compiled,'<p><?= $name ?></p>');
        \Everzet\Jade\Jade::$compiled=$compiled;
        $view=new \Parser\View_Jade(null,['name'=>'Ada'],false);
        self::assertSame('<p>Ada</p>',$this->process($view,'profile.jade'));
        self::assertSame('<p>Ada</p>',$this->process($view,'profile.jade'));
        [$parser,$dumper,$cache]=\Everzet\Jade\Jade::$builds[0];
        self::assertInstanceOf(\Everzet\Jade\Lexer\Lexer::class,$parser->lexer);
        self::assertArrayHasKey('tag',$dumper->visitors);
        self::assertSame(['javascript','cdata','php','style'],array_keys($dumper->filters));
        self::assertDirectoryExists($cache);
    }
    public function testJadeTalePassesTemplateDataAndCacheConfiguration(): void
    {
        require __DIR__.'/fixtures/ParserLifecycleJadeTale.php';
        \Config::set('parser.View_Jade',['cache_dir'=>FUEL_TEST_TMP.'tmp/jade/','pretty'=>true]);
        $view=new \Parser\View_Jade(null,['name'=>'Ada'],false);
        self::assertSame('tale:Ada',$this->process($view,'profile.jade'));
        self::assertTrue(\Tale\Jade\Renderer::$options['pretty']);
        self::assertDirectoryExists(\Tale\Jade\Renderer::$options['cachePath']);
    }
    public function testJadeRejectsMissingSupportedRenderer(): void
    {
        $view=new \Parser\View_Jade(null,[],false);
        $this->expectException(\FuelException::class);
        $this->expectExceptionMessage('No supported Jade renderer');
        $this->process($view,'profile.jade');
    }
    public function testMustacheInitializesFilesystemPartialsLoaderAndRenders(): void
    {
        require __DIR__.'/fixtures/ParserLifecycleMustache.php';
        \Config::set('parser.View_Mustache.environment',['cache_dir'=>'cache','charset'=>'UTF-8','partials'=>['header'=>'Header'],'helpers'=>['upper'=>'strtoupper'],'partials_loader'=>['partials']]);
        $engine=\Parser\View_Mustache::parser();
        self::assertSame(['partials'],$engine->options['partials_loader']->paths);
        self::assertSame(['header'=>'Header'],$engine->options['partials']);
        self::assertSame(['upper'=>'strtoupper'],$engine->options['helpers']);
        self::assertSame($engine,\Parser\View_Mustache::parser());
        $file=FUEL_TEST_TMP.'tmp/profile.mustache';
        file_put_contents($file,'{{name}}');
        $view=new \Parser\View_Mustache(null,['name'=>'Ada'],false);
        self::assertSame('mustache:Ada',$this->process($view,$file));
        $engine->fail=true;
        $this->failing($view,$file,'Mustache boundary failure');
    }
    public function testPlatesRenderingErrorsAreRethrownAfterBufferCleanup(): void
    {
        $engine=new class {
            public string $directory;
            public ?string $extension;
            public function setDirectory($directory) { $this->directory=$directory; }
            public function setFileExtension($extension) { $this->extension=$extension; }
            public function render($name,$data) { throw new RuntimeException('Plates boundary failure'); }
        };
        (new ReflectionProperty(\Parser\View_Plates::class,'_parser'))->setValue(null,$engine);
        $view=new \Parser\View_Plates(null,['name'=>'Ada'],false);
        $this->failing($view,'/templates/broken.tpl','Plates boundary failure');
        self::assertSame('/templates',$engine->directory);
        self::assertSame('tpl',$engine->extension);
    }
    public function testTwigUsesActiveRequestViewSearchPaths(): void
    {
        $this->twig(true);
        \Config::set('parser.View_Twig.views_paths',null);
        $request=\Request::forge('profile',false);
        $module=FUEL_TEST_TMP.'tmp/twig-module/';
        mkdir($module,0700,true);
        $request->add_path($module);
        \Request::active($request);
        $view=new \Parser\View_Twig(null,['name'=>'Ada'],false);
        self::assertSame('twig:Ada:none',$this->process($view,'/templates/profile.twig'));
        self::assertContains($module.'views',\Parser\View_Twig::parser()->loader->paths);
        self::assertContains(APPPATH.'views',\Parser\View_Twig::parser()->loader->paths);
    }
    public function testParserIncludesAreLoadedOnceAndMissingIncludesAreRejected(): void
    {
        $include=FUEL_TEST_TMP.'tmp/parser-include.php';
        file_put_contents($include,'<?php $GLOBALS["parser_include_count"]=($GLOBALS["parser_include_count"] ?? 0)+1;');
        \Config::set('parser.View.include',[$include]);
        \Parser\View::_init();
        \Parser\View::_init();
        self::assertSame(1,$GLOBALS['parser_include_count']);
        \Config::set('parser.View.include',[$include.'.missing']);
        $this->expectException(\FuelException::class);
        $this->expectExceptionMessage('not found');
        \Parser\View::_init();
    }
    public function testParserFactoryFindsRelativeTemplateAndUsesConfiguredEncoding(): void
    {
        $root=FUEL_TEST_TMP.'tmp/parser-relative/';
        mkdir($root.'views',0700,true);
        file_put_contents($root.'views/profile.php','<p><?= $name ?></p>');
        \Finder::instance()->add_path($root,-1);
        \Config::set('parser.extensions.php',\Parser\View::class);
        \Config::set('parser.'.\Parser\View::class.'.auto_encode',true);
        $view=\Parser\View::forge('profile.php',['name'=>'<Ada>']);
        self::assertSame('<p>&lt;Ada&gt;</p>',$view->render());
    }
    public function testHandlebarsCompilesPartialsAndPreservesRendererExceptions(): void
    {
        require __DIR__.'/fixtures/ParserLifecycleHandlebars.php';
        $partials=FUEL_TEST_TMP.'tmp/handlebars-partials/';
        mkdir($partials.'views',0700,true);
        file_put_contents($partials.'views/present.hbs','Present partial');
        \Finder::instance()->add_path($partials,-1);
        $compile=APPPATH.'tmp/parser-hbs-'.bin2hex(random_bytes(6)).'/';
        $source=FUEL_TEST_TMP.'tmp/profile.hbs';
        file_put_contents($source,'Hello {{name}}');
        \Config::set('parser.View_Handlebars',['compile_dir'=>$compile,'force_compile'=>false,'environment'=>['flags'=>123]]);
        $view=new \Parser\View_Handlebars(null,['name'=>'Ada'],false);
        try {
            self::assertSame('hbs:Ada',$this->process($view,$source));
            self::assertSame('Hello {{name}}',\LightnCandy\LightnCandy::$calls[0][0]);
            self::assertSame(123,\LightnCandy\LightnCandy::$calls[0][1]['flags']);
            self::assertSame(['Present partial','[ PARTIAL missing NOT FOUND!]'],\LightnCandy\LightnCandy::$partials);
            self::assertSame('hbs:Ada',$this->process($view,$source));
            self::assertCount(1,\LightnCandy\LightnCandy::$calls);
            $view->set('fail',true,false);
            $this->failing($view,$source,'Handlebars boundary failure');
        } finally {
            if(is_dir($compile)) {
                $files=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($compile,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);
                foreach($files as $file) { $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname()); }
                rmdir($compile);
            }
        }
    }}
