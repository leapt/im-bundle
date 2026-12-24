<?php

declare(strict_types=1);

namespace Leapt\ImBundle\Twig\Node;

use Leapt\ImBundle\Twig\Extension\ImExtension;
use Twig\Attribute\YieldReady;
use Twig\Compiler;
use Twig\Node\CaptureNode;
use Twig\Node\Node;

/**
 * Represents an img tag node.
 *
 * It looks the HTML width and height attributes, and modifies the src attribute to load a cached image
 * with the proper size
 */
#[YieldReady]
class Imresize extends Node
{
    public function __construct(Node $body, int $lineno = 0)
    {
        $capture = new CaptureNode($body, $lineno);
        $capture->setAttribute('raw', true);

        parent::__construct(['body' => $capture], [], $lineno);
    }

    public function compile(Compiler $compiler): void
    {
        $compiler
            ->addDebugInfo($this)
            ->write('$imresizeContent = ')
            ->subcompile($this->getNode('body'))
            ->raw("\n")
            ->write(\sprintf("yield \$this->env->getExtension('%s')->convert(\$imresizeContent);\n", ImExtension::class));
    }
}
