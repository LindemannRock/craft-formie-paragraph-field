<?php
/**
 * LindemannRock Formie Paragraph Field
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2026 LindemannRock
 */

declare(strict_types=1);

namespace lindemannrock\formieparagraphfield\tests\Integration;

use lindemannrock\formieparagraphfield\fields\Paragraph;
use lindemannrock\formieparagraphfield\FormieParagraphField;
use lindemannrock\formieparagraphfield\tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Verifies that custom size labels and keys remain plain builder data.
 *
 * @since 3.6.0
 */
final class PreviewSerializationTest extends TestCase
{
    #[DataProvider('customOptionProvider')]
    public function testBuilderReceivesCustomSizeAsPlainData(string $key, string $label): void
    {
        $settings = FormieParagraphField::$plugin->getSettings();
        $original = $settings->customTextSizes;

        try {
            $settings->customTextSizes = [
                $key => [
                    'label' => $label,
                    'classes' => 'test-size',
                ],
            ];

            $preview = (new Paragraph(['textSize' => $key]))->defineFormBuilderPreviewSchema();
            self::assertContains(['label' => $label, 'value' => $key], $preview[1]['options']);
            self::assertSame($key, $preview[1]['value']['fallback']);
        } finally {
            $settings->customTextSizes = $original;
        }
    }

    public static function customOptionProvider(): array
    {
        return [
            'closing brace' => ['size}', 'Break } label'],
            'template opener' => ['price${tier}', 'Price ${value}'],
            'quotes and slash' => ['quote"slash\\', 'Quote " and reverse \\'],
            'unicode and html-like text' => ['size-日本語', '日本語 </div><img src=x onerror=alert(1)>'],
        ];
    }
}
