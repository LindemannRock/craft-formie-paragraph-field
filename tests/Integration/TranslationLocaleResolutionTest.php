<?php
/**
 * Formie Paragraph Field plugin for Craft CMS 5.x
 *
 * @copyright Copyright (c) 2026 LindemannRock
 */

declare(strict_types=1);

namespace lindemannrock\formieparagraphfield\tests\Integration;

use Craft;
use lindemannrock\base\testing\IntegrationTestCase;

/**
 * @since 4.0.1
 */
final class TranslationLocaleResolutionTest extends IntegrationTestCase
{
    public function testBokmalResolvesWithoutChangingNynorsk(): void
    {
        $root = dirname(__DIR__, 2) . '/src/translations';
        $messages = require $root . '/no/formie-paragraph-field.php';
        self::assertSame($messages, require $root . '/nb/formie-paragraph-field.php');
        $key = 'Base';
        self::assertNotSame($key, $messages[$key]);

        foreach (['nb', 'nb-NO', 'no', 'no-NO'] as $language) {
            self::assertSame($messages[$key], Craft::t('formie-paragraph-field', $key, [], $language), $language);
        }
        foreach (['nn', 'nn-NO'] as $language) {
            self::assertSame($key, Craft::t('formie-paragraph-field', $key, [], $language), $language);
        }
    }
}
