# Modern PHP renderer acceptance

The development package accepts PHP 8.4, 8.5 and 8.6 after verification on
8.4.28, 8.5.13 and 8.6.0 on Linux. Existing Composer identity, installation
directory and the conflict with `fuel/parser` remain unchanged.

Twig is optional. Require `twig/twig` in the consuming application's Composer
manifest when using `.twig` views. The acceptance fixture pins Twig 3.31.1 and
uses Michelf Markdown 1.9.1 supplied by the remastered core. These packages are
also listed in Composer suggestions.

For the tested modern Twig escaping configuration, add the following to the
application's `config/parser.php`:

```php
return array(
    'View_Twig' => array(
        'auto_encode' => false,
        'environment' => array('autoescape' => 'html'),
    ),
);
```

This lets Twig handle HTML context escaping without Fuel pre-encoding the same
data. Existing Parser defaults remain unchanged, so adopt the policy explicitly
and review templates that intentionally use raw content or non-HTML contexts.

The core's `tools/verify-companions.php --group=parser` passed eight checks per
runtime: real Twig rendering, includes, Fuel extension functions, malicious
value escaping without double encoding, configured strict variable failures,
and actual Markdown headings/inline markup. Other optional engines, legacy Twig
versions and every template feature are outside this acceptance scope.

See the core's `docs/companion-acceptance.md` for reproduction and release scope.
