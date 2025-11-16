<?php

namespace K6\CPT;

/**
 * Enum representing supported field types for rendering and sanitizing meta box inputs.
 */
enum FieldType: string
{
    case TEXT      = 'text';
    case TEXTAREA  = 'textarea';
    case NUMBER    = 'number';
    case DATE      = 'date';
    case URL       = 'url';
    case EMAIL     = 'email';
    case SELECT    = 'select';
    case CHECKBOX  = 'checkbox';
}
