<?php

declare(strict_types=1);

namespace Leapt\ImBundle\Tests\Twig\TokenParser;

use Leapt\ImBundle\Manager;
use Leapt\ImBundle\Twig\Extension\ImExtension;
use Leapt\ImBundle\Wrapper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;
use Twig\Environment;
use Twig\Loader\ArrayLoader;

final class ImresizeTest extends TestCase
{
    #[DataProvider('provideTemplates')]
    public function testRender(string $template, string $expected): void
    {
        foreach ([false, true] as $useYield) {
            $env = new Environment(new ArrayLoader(['index' => $template]), [
                'strict_variables' => true,
                'use_yield' => $useYield,
            ]);
            $env->addExtension(new ImExtension(new Manager(new Wrapper(Process::class), 'app/', '../web/', 'cache/im')));

            self::assertSame($expected, $env->render('index', ['path' => '/img.jpg', 'html' => '<b>']));
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function provideTemplates(): iterable
    {
        yield 'tag' => [
            'before {% imresize %}<img src="/img.jpg" width="100">{% endimresize %} after',
            'before <img src="/cache/im/100x/img.jpg" width="100"> after',
        ];
        yield 'tag with dynamic content' => [
            '{% imresize %}{% for width in [100, 200] %}<img src="{{ path }}" width="{{ width }}">{% endfor %}{{ html }}{% endimresize %}',
            '<img src="/cache/im/100x/img.jpg" width="100"><img src="/cache/im/200x/img.jpg" width="200">&lt;b&gt;',
        ];
        yield 'tag in a block' => [
            '{% block body %}{% imresize %}<img src="{{ path }}" height="50">{% endimresize %}{% endblock %}',
            '<img src="/cache/im/x50/img.jpg" height="50">',
        ];
        yield 'several tags' => [
            '{% imresize %}<img src="/a.jpg" width="1">{% endimresize %}{% imresize %}<img src="/b.jpg" width="2">{% endimresize %}',
            '<img src="/cache/im/1x/a.jpg" width="1"><img src="/cache/im/2x/b.jpg" width="2">',
        ];
        yield 'empty tag' => ['{% imresize %}{% endimresize %}', ''];
        yield 'function' => ["{{ imresize(path, '120x') }}", '/cache/im/120x/img.jpg'];
        yield 'filter' => ["{{ path|imresize('120x') }}", '/cache/im/120x/img.jpg'];
    }
}
