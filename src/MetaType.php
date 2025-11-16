<?php

namespace LINKRATE\CPT;

/**
 * Enum representing supported meta value types for WordPress register_post_meta().
 */
enum MetaType: string
{
    case STRING  = 'string';
    case INTEGER = 'integer';
    case NUMBER  = 'number';
    case BOOLEAN = 'boolean';
}
