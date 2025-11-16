<?php

namespace LINKRATE\CPT\Field;
use LINKRATE\CPT\MetaType;
use LINKRATE\CPT\Field;

/**
 * Simple single-line text field.
 */
class TextField extends Field
{
    public function __construct(string $key, string $label, MetaType $meta_type = MetaType::STRING)
    {
        parent::__construct($key, $label, $meta_type);
    }

    public function renderInput(string $fieldId, mixed $value): string
    {
        return sprintf(
            '<input type="text" id="%1$s" name="%1$s" value="%2$s"%3$s>',
            esc_attr($fieldId),
            esc_attr((string) $value),
            $this->buildAttributesString()
        );
    }

    protected function defaultSanitize(mixed $value): mixed
    {
        return sanitize_text_field((string) $value);
    }
}
