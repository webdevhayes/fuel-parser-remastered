<?php
namespace Tale\Jade {
    class Renderer {
        public static array $options=[];
        public function __construct($options) { self::$options=$options; }
        public function render($file,$data) { return 'tale:'.$data['name']; }
    }
}
