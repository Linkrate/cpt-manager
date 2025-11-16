<?php

namespace LINKRATE\CPT\Field;
use LINKRATE\CPT\MetaType;
use LINKRATE\CPT\Field;

/**
 * Numeric field (float or integer, depending on MetaType).
 */
class NumberField extends Field
{
    public function __construct(string $key, string $label, MetaType $meta_type = MetaType::NUMBER)
    {
        parent::__construct($key, $label, $meta_type);
    }

    public function renderInput(string $fieldId, mixed $value): string
    {
        return sprintf(
            '<input type="number" id="%1$s" name="%1$s" value="%2$s"%3$s>',
            esc_attr($fieldId),
            esc_attr((string) $value),
            $this->buildAttributesString()
        );
    }

    protected function defaultSanitize(mixed $value): mixed
    {
        if (!is_numeric($value)) {
            return 0;
        }

        // If meta type is INTEGER, cast to int
        if ($this->meta_type === MetaType::INTEGER) {
            return (int) $value;
        }

        // Otherwise store as number/float
        return $value + 0;
    }

    /**
     * Set "min" HTML attribute.
     *
     * @param int|float|string $min
     * @return $this
     */
    public function min(int|float|string $min): self
    {
        $this->attributes['min'] = (string) $min;
        return $this;
    }

    /**
     * Set "max" HTML attribute.
     *
     * @param int|float|string $max
     * @return $this
     */
    public function max(int|float|string $max): self
    {
        $this->attributes['max'] = (string) $max;
        return $this;
    }

    /**
     * Set "step" HTML attribute.
     *
     * @param int|float|string $step
     * @return $this
     */
    public function step(int|float|string $step): self
    {
        $this->attributes['step'] = (string) $step;
        return $this;
    }
}
