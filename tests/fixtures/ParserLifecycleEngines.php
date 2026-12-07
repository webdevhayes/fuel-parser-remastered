<?php
namespace {
    class Smarty
    {
        public array $settings=[];
        public array $plugins=[];
        public array $assigned=[];
        public array $files=[];
        public bool $fail=false;
        public function __set($key,$value) { $this->settings[$key]=$value; }
        public function __get($key) { return $this->settings[$key] ?? null; }
        public function addPluginsDir($paths) { $this->settings['plugins_dir']=$paths; }
        public function registerPlugin($type,$name,$callback) { $this->plugins[$name]=[$type,$callback]; }
        public function assign($data) { $this->assigned=$data; }
        public function fetch($file) { $this->files[]=$file; if($this->fail) { throw new \RuntimeException('Smarty boundary failure'); } return 'smarty:'.$this->assigned['name']; }
    }
    class Dwoo
    {
        public array $settings=[];
        public array $renders=[];
        public bool $fail=false;
        public function setCacheTime($value) { $this->settings['cache_time']=$value; }
        public function setCacheDir($value) { $this->settings['cache_dir']=$value; }
        public function setCompileDir($value) { $this->settings['compile_dir']=$value; }
        public function setSecurityPolicy($value) { $this->settings['security']=$value; }
        public function get($file,$data) { $this->renders[]=[$file,$data]; if($this->fail) { throw new \RuntimeException('Dwoo boundary failure'); } return 'dwoo:'.$data['name']; }
    }
    class Dwoo_Compiler
    {
        public array $settings=[];
        public function setAutoEscape($value) { $this->settings['escape']=$value; }
        public function setLooseOpeningHandling($value) { $this->settings['spaces']=$value; }
        public function setNestedCommentsHandling($value) { $this->settings['comments']=$value; }
        public function setDelimiters($left,$right) { $this->settings['delimiters']=[$left,$right]; }
    }
    class Dwoo_Security_Policy
    {
        public array $settings=[];
        public function setPhpHandling($value) { $this->settings['php']=$value; }
        public function allowPhpFunction($value) { $this->settings['functions']=$value; }
    }
    class PHPTAL
    {
        public const XHTML=1;
        public const HTML5=2;
        public array $settings=[];
        public array $data=[];
        public string $template='';
        public bool $fail=false;
        public function setEncoding($v) { $this->settings['encoding']=$v; }
        public function setOutputMode($v) { $this->settings['output']=$v; }
        public function setTemplateRepository($v) { $this->settings['repository']=$v; }
        public function setPhpCodeDestination($v) { $this->settings['cache']=$v; }
        public function setCacheLifetime($v) { $this->settings['lifetime']=$v; }
        public function setForceReparse($v) { $this->settings['reparse']=$v; }
        public function set($key,$value) { $this->data[$key]=$value; }
        public function setTemplate($v) { $this->template=$v; }
        public function execute() { if($this->fail) { throw new \RuntimeException('Phptal boundary failure'); } return 'phptal:'.$this->data['name']; }
    }
    class HamlParser
    {
        public static string $compiled;
        public array $parses=[];
        public function parse($file,$cache) { $this->parses[]=[$file,$cache]; return self::$compiled; }
    }
}
namespace Lex {
    class Parser
    {
        public static array $noparse=[];
        public bool $fail=false;
        public array $calls=[];
        public function scopeGlue($glue) { $this->calls['glue']=$glue; }
        public static function injectNoparse($template) { self::$noparse[]=$template; }
        public function parse($text,$data,$callback,$php) { $this->calls['parse']=[$text,$data,$callback,$php]; if($this->fail) { throw new \RuntimeException('Lex boundary failure'); } return 'lex:'.$data['name']; }
    }
}
