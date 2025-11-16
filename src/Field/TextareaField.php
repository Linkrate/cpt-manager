<?php

namespace LINKRATE\CPT\Field;
use LINKRATE\CPT\MetaType;
use LINKRATE\CPT\Field;

/**
 * Multi-line textarea field.
 */
class TextareaField extends Field
{
    public function __construct(string $key, string $label, MetaType $meta_type = MetaType::STRING)
    {
        parent::__construct($key, $label, $meta_type);
    }

    public function renderInput(string $fieldId, mixed $value): string
    {
        // Ensure rows attribute has some default if not set
        if (!isset($this->attributes['rows'])) {
            $this->attributes['rows'] = '4';
        }

        return sprintf(
            '<textarea id="%1$s" name="%1$s"%3$s>%2$s</textarea>',
            esc_attr($fieldId),
            esc_textarea((string) $value),
            $this->buildAttributesString()
        );
    }

    protected function defaultSanitize(mixed $value): mixed
    {
        return sanitize_textarea_field((string) $value);
    }

    /**
     * Set the "rows" attribute (only meaningful for textarea fields).
     *
     * @param int $rows
     * @return $this
     */
    public function rows(int $rows): self
    {
        $this->attributes['rows'] = (string) $rows;
        return $this;
    }
}
