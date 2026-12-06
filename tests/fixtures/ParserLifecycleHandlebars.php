<?php
namespace LightnCandy;
class LightnCandy
{
    public static array $calls=[];
    public static array $partials=[];
    public static function compile($text,$options)
    {
        self::$calls[]=[$text,$options];
        self::$partials[]=($options['partialresolver'])([],'present');
        self::$partials[]=($options['partialresolver'])([],'missing');
        return 'return static function($data) { if (!empty($data["fail"])) { throw new \RuntimeException("Handlebars boundary failure"); } return "hbs:".$data["name"]; };';
    }
}
