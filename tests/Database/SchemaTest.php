<?php

declare(strict_types=1);

namespace Hofff\Contao\LanguageRelations\News\Test\Database;

use Hofff\Contao\LanguageRelations\News\Database\Schema;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

use function array_keys;
use function ltrim;

#[CoversClass(Schema::class)]
final class SchemaTest extends TestCase
{
    public function testProvidesAllViews(): void
    {
        $views = [];
        foreach ((new Schema())->views() as $view) {
            $views[$view->getName()] = $view->getSql();
        }

        self::assertSame(
            [
                'hofff_language_relations_news_item',
                'hofff_language_relations_news_relation',
                'hofff_language_relations_news_aggregate',
                'hofff_language_relations_news_tree',
            ],
            array_keys($views),
        );

        foreach ($views as $sql) {
            self::assertStringStartsWith('SELECT', ltrim($sql));
        }
    }
}
