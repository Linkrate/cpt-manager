<?php

namespace LINKRATE\CPT\Field;
use LINKRATE\CPT\MetaType;
use LINKRATE\CPT\Field;

/**
 * <select> dropdown field.
 */
class SelectField extends Field
{
    /**
     * Key/value options for the select list.
     *
     * @var array<string,string>
     */
    public array $options = [];

    /**
     * @param string              $key
     * @param string              $label
     * @param array<string,string> $options
     * @param MetaType            $meta_type
     */
    public function __construct(string $key, string $label, array $options, MetaType $meta_type = MetaType::STRING)
    {
        parent::__construct($key, $label, $meta_type);
        $this->options = $options;
    }

    public function renderInput(string $fieldId, mixed $value): string
    {
        $attr = $this->buildAttributesString();
        $html = sprintf(
            '<select id="%1$s" name="%1$s"%2$s>',
            esc_attr($fieldId),
            $attr
        );

        foreach ($this->options as $optValue => $optLabel) {
            $html .= sprintf(
                '<option value="%s"%s>%s</option>',
                esc_attr($optValue),
                selected((string) $value, (string) $optValue, false),
                esc_html($optLabel)
            );
        }

        $html .= '</select>';

        return $html;
    }

    protected function defaultSanitize(mixed $value): mixed
    {
        // simple text sanitize, could also validate against $this->options keys
        return sanitize_text_field((string) $value);
    }

    /**
     * Replace the options for this select field.
     *
     * @param array<string,string> $options
     * @return $this
     */
    public function setOptions(array $options): self
    {
        $this->options = $options;
        return $this;
    }
}
