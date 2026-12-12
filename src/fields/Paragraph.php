<?php
/**
 * Formie Paragraph Field plugin for Craft CMS 5.x
 *
 * @link      https://lindemannrock.com
 * @copyright Copyright (c) 2025-2026 LindemannRock
 */

namespace lindemannrock\formieparagraphfield\fields;

use Craft;
use craft\base\ElementInterface;
use craft\helpers\Html;
use craft\helpers\Template;
use GraphQL\Type\Definition\Type;

use lindemannrock\formieparagraphfield\FormieParagraphField;
use Twig\Markup;
use verbb\formie\base\CosmeticField;
use verbb\formie\elements\Form;
use verbb\formie\helpers\SchemaHelper;

/**
 * Paragraph Field
 *
 * @since 1.0.0
 */
class Paragraph extends CosmeticField
{
    // Static Methods
    // =========================================================================

    public static function displayName(): string
    {
        return Craft::t('formie', 'Paragraph');
    }

    public static function getSvgIcon(): string
    {
        return '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M5 8H23M5 14H23M5 20H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>';
    }

    public static function getSvgIconPath(): string
    {
        return '';
    }


    // Properties
    // =========================================================================

    /**
     * @var string|null Plain-text paragraph content. Line breaks are converted to <br> tags; HTML is escaped.
     */
    public ?string $paragraphContent = null;

    /**
     * @var string|null Text size key (e.g., textBase, textLG, custom). Null means "inherit plugin default".
     */
    public ?string $textSize = null;

    // Public Methods
    // =========================================================================

    /**
     * @inheritdoc
     */
    public function init(): void
    {
        parent::init();

        if ($this->textSize !== null) {
            return;
        }

        $default = FormieParagraphField::$plugin?->getSettings()->defaultTextSize;
        $this->textSize = $default ?: 'textBase';
    }
    
    /**
     * Get text size options for the field settings
     * @return array
     */
    private function getTextSizeOptions(): array
    {
        $plugin = FormieParagraphField::$plugin;
        if ($plugin === null) {
            return [];
        }

        $options = [];
        foreach ($plugin->getSettings()->getAvailableTextSizes() as $value => $config) {
            $options[] = [
                'label' => Craft::t('formie-paragraph-field', $config['label']),
                'value' => $value,
            ];
        }
        return $options;
    }

    public function defineFormBuilderPreviewSchema(): array
    {
        return [
            SchemaHelper::previewMessage(Craft::t('formie-paragraph-field', 'Size:')),
            SchemaHelper::previewSelect([
                'options' => $this->getTextSizeOptions(),
                'value' => SchemaHelper::previewBind('field.textSize', $this->textSize),
                'showPlaceholderOption' => false,
            ]),
            SchemaHelper::previewTextarea([
                'value' => SchemaHelper::previewBind('field.paragraphContent', ''),
                'placeholder' => Craft::t('formie-paragraph-field', 'Paragraph content will appear here'),
            ]),
        ];
    }

    protected function defineClientRenderedType(): string
    {
        return 'content';
    }

    protected function defineClientRenderedInput(): array
    {
        return array_merge(parent::defineClientRenderedInput(), [
            'contentHtml' => $this->renderParagraph(),
            'labelHidden' => true,
        ]);
    }

    public function renderInput(Form $form, mixed $value): Markup
    {
        return Template::raw($this->renderParagraph());
    }

    private function renderParagraph(): string
    {
        // Get the paragraph content and render it through Twig to support translations
        $content = $this->getRenderedParagraphContent();

        $plugin = FormieParagraphField::$plugin;
        $textSizeClass = $plugin !== null
            ? $plugin->getSettings()->getTextSizeClasses($this->textSize)
            : 'text-base';

        // Build classes array
        $classes = [
            'fui-paragraph',
            'text-brand',
            'block',
            $textSizeClass,
        ];

        // Add custom CSS classes if set
        if ($this->cssClasses) {
            $classes[] = $this->cssClasses;
        }

        // Return the paragraph with proper classes
        $html = '<p class="' . Html::encode(implode(' ', $classes)) . '">' . $content . '</p>';

        return $html;
    }

    public function getRenderedParagraphContent(): string
    {
        $content = trim($this->paragraphContent ?? '');

        if ($content === '') {
            return '';
        }

        return nl2br(Html::encode(Craft::t('formie', $content)));
    }
    
    /**
     * @inheritdoc
     */
    public function getSettingGqlTypes(): array
    {
        return array_merge(parent::getSettingGqlTypes(), [
            'paragraphContent' => [
                'name' => 'paragraphContent',
                'type' => Type::string(),
            ],
            'textSize' => [
                'name' => 'textSize',
                'type' => Type::string(),
            ],
        ]);
    }
    
    /**
     * @inheritdoc
     */
    public static function getReferenceBlockTemplatePath(): string
    {
        return 'formie-paragraph-field/fields/paragraph/email';
    }


    public function defineFormBuilderGeneralSchema(): array
    {
        return [
            SchemaHelper::labelField([
                'label' => Craft::t('formie', 'Name'),
                'instructions' => Craft::t('formie', 'The name for this field displayed in the form builder.'),
            ]),
            SchemaHelper::textareaField([
                'label' => Craft::t('formie-paragraph-field', 'Paragraph Content'),
                'instructions' => Craft::t('formie-paragraph-field', 'The content to be displayed. Line breaks will be converted to <br> tags.'),
                'name' => 'paragraphContent',
                'validation' => 'required',
                'required' => true,
                'rows' => 4,
            ]),
            SchemaHelper::selectField([
                'label' => Craft::t('formie-paragraph-field', 'Text Size'),
                'instructions' => Craft::t('formie-paragraph-field', 'Choose the size for the paragraph text.'),
                'name' => 'textSize',
                'options' => $this->getTextSizeOptions(),
            ]),
            SchemaHelper::includeInEmailFieldSummariesField(),
        ];
    }

    public function defineFormBuilderAdvancedSchema(): array
    {
        return [
            SchemaHelper::handleField(),
            SchemaHelper::cssClasses(),
            SchemaHelper::containerAttributesField(),
        ];
    }

    public function defineFormBuilderConditionsSchema(): array
    {
        return [
            SchemaHelper::enableConditionsField(),
            SchemaHelper::conditionsField(),
        ];
    }

    protected function defineSubmissionHtml(mixed $value, ?ElementInterface $element, bool $inline): string
    {
        // Paragraph is a cosmetic field - just show the content in the submission view
        $content = $this->getRenderedParagraphContent();
        
        $label = Html::encode(Craft::t('formie-paragraph-field', 'Paragraph Field'));

        return '<div class="fui-paragraph-display" style="padding: 10px; background: #f7f7f7; border-radius: 4px; color: #666;">' .
               '<small style="display: block; color: #999; margin-bottom: 5px;">' . $label . '</small>' .
               $content .
               '</div>';
    }
}
