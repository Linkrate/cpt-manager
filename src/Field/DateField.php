<?php

namespace LINKRATE\CPT\Field;
use LINKRATE\CPT\MetaType;
use LINKRATE\CPT\Field;

/**
 * HTML5 date field (stored as string, e.g. "2025-11-16").
 */
class DateField extends Field
{
    public function __construct(string $key, string $label, MetaType $meta_type = MetaType::STRING)
    {
        parent::__construct($key, $label, $meta_type);
    }

    public function renderInput(string $fieldId, mixed $value): string
    {
        return sprintf(
            '<input type="date" id="%1$s" name="%1$s" value="%2$s"%3$s>',
            esc_attr($fieldId),
            esc_attr((string) $value),
            $this->buildAttributesString()
        );
    }

    protected function defaultSanitize(mixed $value): mixed
    {
        // simple text sanitize, additional validation could be added here
        return sanitize_text_field((string) $value);
    }
}
