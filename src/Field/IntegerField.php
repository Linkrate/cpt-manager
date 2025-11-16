<?php

namespace LINKRATE\CPT\Field;
use LINKRATE\CPT\MetaType;
use LINKRATE\CPT\Field;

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
