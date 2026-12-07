<?php
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class SmartyExtensionLifecycleCoverageTest extends TestCase
{
    private Smarty $smarty;
    private \Parser\Smarty_Fuel_Extension $extension;
    protected function setUp(): void
    {
        require __DIR__.'/fixtures/ParserLifecycleEngines.php';
        $this->smarty=new Smarty;
        $this->extension=new \Parser\Smarty_Fuel_Extension($this->smarty);
    }
    public function testPluginRegistrationProducesCallableCoreHelpers(): void
    {
        self::assertSame('function',$this->smarty->plugins['config'][0]);
        self::assertSame('block',$this->smarty->plugins['form'][0]);
        self::assertSame(\Fuel::VERSION,($this->smarty->plugins['fuel_version'][1])());
        \Config::set('smarty_lifecycle.value','configured');
        self::assertSame('configured',($this->smarty->plugins['config'][1])(['item'=>'smarty_lifecycle.value']));
        self::assertSame('https://example.test/',($this->smarty->plugins['base_url'][1])());
        foreach($this->smarty->plugins as [$type,$callback]) { self::assertTrue(is_callable($callback)); }
    }
    public function testUrlNamedRoutesLanguageAndUriSegments(): void
    {
        \Router::add('articles/(:num)',['controller/action','name'=>'article']);
        self::assertSame('https://example.test/articles/42',$this->extension->url(['uri'=>'article','params'=>[42]]));
        self::assertSame('https://example.test/plain',$this->extension->url(['uri'=>'plain']));
        self::assertSame('https://example.test/',$this->extension->url([]));
        \Lang::set('smarty_lifecycle.greeting','Hello :name');
        self::assertSame('Hello Ada',$this->extension->lang_get(['line'=>'smarty_lifecycle.greeting','params'=>['name'=>'Ada']]));
        self::assertSame('fallback',$this->extension->lang_get(['line'=>'smarty_missing','default'=>'fallback','lang'=>'en']));
        $request=\Request::forge('account/profile',false);
        \Request::active($request);
        self::assertSame('profile',$this->extension->uri_segment(['segment'=>2]));
        self::assertSame(['account','profile'],($this->smarty->plugins['uri_segments'][1])());
    }
    public function testFormBlockAndFieldsetBlockRespectOpeningAndClosingPhases(): void
    {
        $repeat=true;
        $open=$this->extension->form(['attrs'=>['action'=>'https://example.test/save'],'hidden'=>['token'=>'a&b']],null,$this->smarty,$repeat);
        self::assertStringContainsString('action="https://example.test/save"',$open);
        self::assertStringContainsString('name="token" value="a&amp;b"',$open);
        self::assertStringContainsString('<legend>Account</legend>',$this->extension->form_fieldset(['attrs'=>['id'=>'account'],'legend'=>'Account'],null,$this->smarty,$repeat));
        $repeat=false;
        self::assertSame('content</form>',$this->extension->form([],'content',$this->smarty,$repeat));
        self::assertSame('content</fieldset>',$this->extension->form_fieldset([],'content',$this->smarty,$repeat));
        self::assertStringContainsString('for="form_name"',$this->extension->form_label(['text'=>'Name','id'=>'name']));
        self::assertStringContainsString('name="choice"',$this->extension->form_select(['field'=>'choice','values'=>'a','options'=>['a'=>'Alpha']]));
        self::assertStringContainsString('value="a" selected',$this->extension->form_select(['field'=>'choice','values'=>'a','options'=>['a'=>'Alpha']]));
    }
    public function testRequestHelpersReadQueryPostAndDefaultValues(): void
    {
        $_GET=['query'=>'query-value'];
        $_POST=['body'=>'post-value'];
        $_SERVER['REQUEST_METHOD']='POST';
        (new ReflectionProperty(\Input::class,'instance'))->setValue(null,null);
        self::assertSame('query-value',$this->extension->input_get(['index'=>'query']));
        self::assertSame('post-value',$this->extension->input_post(['index'=>'body']));
        self::assertSame('post-value',$this->extension->form_val(['index'=>'body']));
        self::assertSame('default',$this->extension->input_post(['index'=>'missing','default'=>'default']));
        self::assertSame('default',$this->extension->input_get(['index'=>'missing','default'=>'default']));
        self::assertSame('default',$this->extension->form_val(['index'=>'missing','default'=>'default']));
    }
    public function testAssetHelpersAddSearchPathsFindFilesAndRenderGroups(): void
    {
        class_exists('Asset');
        \Config::set('asset.add_mtime',false);
        $path=FUEL_TEST_TMP.'tmp/assets/';
        mkdir($path.'nested',0700,true);
        file_put_contents($path.'nested/site.css','body{}');
        $this->extension->asset_add_path(['path'=>$path,'type'=>'css']);
        self::assertSame($path.'nested/site.css',$this->extension->asset_find_file(['file'=>'site.css','type'=>'css','folder'=>'nested']));
        self::assertFalse($this->extension->asset_find_file(['file'=>'missing.css','type'=>'css']));
        self::assertStringContainsString('href="https://cdn.example.test/site.css"',$this->extension->asset_css(['refs'=>'https://cdn.example.test/site.css']));
        self::assertStringContainsString('src="https://cdn.example.test/site.js"',$this->extension->asset_js(['refs'=>'https://cdn.example.test/site.js']));
        self::assertStringContainsString('src="https://cdn.example.test/avatar.png"',$this->extension->asset_img(['refs'=>'https://cdn.example.test/avatar.png','attrs'=>['alt'=>'Avatar']]));
        $this->extension->asset_css(['refs'=>'https://cdn.example.test/group.css','group'=>'page']);
        self::assertStringContainsString('group.css',$this->extension->asset_render(['group'=>'page']));
        self::assertStringContainsString('href="https://example.test/account"',$this->extension->html_anchor(['href'=>'account','text'=>'Account','attrs'=>['class'=>'nav']]));
    }
    public function testSessionFlashAndMarkdownBlocksUseCoreServices(): void
    {
        class_exists('Session');
        $settings=require COREPATH.'config/session.php';
        $settings['driver']='file';
        $settings['file']=['cookie_name'=>'smarty_flash_'.bin2hex(random_bytes(6)),'path'=>FUEL_TEST_TMP.'tmp','gc_probability'=>0];
        $settings['match_ua']=false;
        $settings['rotation_time']=false;
        \Config::set('session',$settings);
        $session=\Session::forge();
        try {
            $session->set_flash('notice','Saved');
            self::assertSame('Saved',$this->extension->session_get_flash(['var'=>'notice']));
            self::assertSame('fallback',$this->extension->session_get_flash(['var'=>'missing','default'=>'fallback','expire'=>true]));
        } finally { $session->close(false); }
        $repeat=true;
        self::assertNull($this->extension->markdown_parse([],null,$this->smarty,$repeat));
        $repeat=false;
        self::assertSame("<p><strong>Bold</strong></p>\n",$this->extension->markdown_parse([],'**Bold**',$this->smarty,$repeat));
    }

    #[DataProvider('twigFunctionVersions')]
    public function testTwigExtensionRegistersVersionSpecificCallableHelpers(string $version): void
    {
        require __DIR__.'/fixtures/ParserLifecycleTwigBase.php';
        require __DIR__.'/fixtures/'.($version==='3'?'ParserLifecycleTwigModern.php':'ParserLifecycleTwigLegacy.php');
        if($version==='2') { require __DIR__.'/fixtures/ParserLifecycleTwigSimpleFunction.php'; }
        $extension=new \Parser\Twig_Fuel_Extension;
        self::assertSame('fuel',$extension->getName());
        self::assertSame(\Fuel::VERSION,$extension->fuel_version());
        self::assertSame('https://example.test/plain',$extension->url('plain'));
        \Router::add('profile/(:num)',['controller/action','name'=>'profile']);
        self::assertSame('https://example.test/profile/9',$extension->url('profile',[9]));
        $functions=$extension->getFunctions();
        $callbacks=[];
        foreach($functions as $key=>$function) {
            if($version==='1') { $callbacks[$key]=isset($function->owner) ? [$function->owner,$function->method] : $function->callback; }
            else { $callbacks[$function->name]=$function->callback; }
        }
        \Config::set('twig_lifecycle.value','configured');
        self::assertSame('configured',($callbacks['config'])('twig_lifecycle.value'));
        self::assertSame('https://example.test/',($callbacks['base_url'])());
        self::assertStringContainsString('name="account"',($callbacks['form_input'])('account','Ada'));
        self::assertSame(\Fuel::VERSION,($callbacks['fuel_version'])());
        self::assertArrayHasKey('theme_asset_img',$callbacks);
        $theme=(new ReflectionClass(\Theme::class))->newInstanceWithoutConstructor();
        $theme->asset=\Asset::instance();
        (new ReflectionProperty(\Theme::class,'instances'))->setValue(null,['_default_'=>$theme]);
        self::assertStringContainsString('style.css',$extension->theme_asset_css('https://cdn.example.test/style.css'));
        self::assertStringContainsString('script.js',$extension->theme_asset_js('https://cdn.example.test/script.js'));
        self::assertStringContainsString('avatar.png',$extension->theme_asset_img('https://cdn.example.test/avatar.png'));
    }
    public static function twigFunctionVersions(): array { return [['3'],['2'],['1']]; }
    public function testOptionalAuthHelpersForwardConditionsResultsAndFailures(): void
    {
        require __DIR__.'/fixtures/ParserLifecycleAuth.php';
        self::assertTrue($this->extension->auth_has_access(['cond'=>'articles.read']));
        self::assertFalse($this->extension->auth_has_access(['cond'=>'articles.write']));
        self::assertTrue($this->extension->auth_check());
        self::assertSame([['has_access','articles.read'],['has_access','articles.write'],['check']],Auth::$calls);
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Auth boundary failure');
        $this->extension->auth_has_access(['cond'=>'explode']);
    }}
