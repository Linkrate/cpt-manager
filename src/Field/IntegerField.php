<?php

namespace K6\CPT\Field;
use K6\CPT\MetaType;
use K6\CPT\Field;

/**
 * Convenience field for integer-only numbers.
 *
 * This is just a NumberField with MetaType::INTEGER.
 */
class IntegerField extends NumberField
{
    public function __construct(string $key, string $label)
    {
        parent::__construct($key, $label, MetaType::INTEGER);
    }
}
