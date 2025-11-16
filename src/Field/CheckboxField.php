<?php

namespace LINKRATE\CPT\Field;
use LINKRATE\CPT\MetaType;
use LINKRATE\CPT\Field;

/**
 * Checkbox field.
 *
 * Stores "1" for checked and "0" for unchecked by default,
 * while using MetaType::BOOLEAN for register_post_meta().
 */
class CheckboxField extends Field
{
    /** @var string Label text shown next to the checkbox. */
    public string $checkbox_label;

    public function __construct(string $key, string $label, MetaType $meta_type = MetaType::BOOLEAN)
    {
        parent::__construct($key, $label, $meta_type);
        $this->checkbox_label = $label;
    }

    public function renderInput(string $fieldId, mixed $value): string
    {
        $checked = !empty($value) && $value !== '0';
        $attr = $this->buildAttributesString();

        return sprintf(
            '<label><input type="checkbox" id="%1$s" name="%1$s" value="1"%2$s %3$s> %4$s</label>',
            esc_attr($fieldId),
            checked($checked, true, false),
            $attr,
            esc_html($this->checkbox_label)
        );
    }

    /**
     * For checkboxes we treat "not present in POST" as "0" (unchecked),
     * so we always return a raw value (never null).
     *
     * @param array<string,mixed> $source
     * @return mixed
     */
    public function extractRawValueFromRequest(array $source): mixed
    {
        return isset($source[$this->key]) ? '1' : '0';
    }

    protected function defaultSanitize(mixed $value): mixed
    {
        return ($value === '1' || $value === 1 || $value === true) ? '1' : '0';
    }

    /**
     * Set a custom label for the checkbox text.
     *
     * @param string $label
     * @return $this
     */
    public function setCheckboxLabel(string $label): self
    {
        $this->checkbox_label = $label;
        return $this;
    }
}
