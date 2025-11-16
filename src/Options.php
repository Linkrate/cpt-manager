<?php

namespace LINKRATE\CPT;

/**
 * Options describing how the CPT behaves in the editor and meta box UI.
 *
 * It controls:
 * - the meta box ID and title
 * - whether to force the Classic Editor for this CPT
 * - whether to hide the default "Custom Fields" meta box
 */
class Options
{
    /** @var string|null Meta box ID. If null, a default based on post type will be used. */
    public ?string $meta_box_id;

    /** @var string Meta box title displayed in the editor. */
    public string $meta_box_title;

    /** @var bool Whether to disable the Block Editor (Gutenberg) and force the Classic Editor. */
    public bool $classic_editor;

    /** @var bool Whether to hide the default "Custom Fields" meta box. */
    public bool $hide_custom_fields_metabox;

    /**
     * Options constructor.
     *
     * @param string|null $meta_box_id                Custom meta box ID or null for default.
     * @param string      $meta_box_title             Meta box title.
     * @param bool        $classic_editor             Whether to use the Classic Editor.
     * @param bool        $hide_custom_fields_metabox Whether to hide the "Custom Fields" meta box.
     */
    public function __construct(
        ?string $meta_box_id = null,
        string $meta_box_title = 'Details',
        bool $classic_editor = false,
        bool $hide_custom_fields_metabox = true
    ) {
        $this->meta_box_id                = $meta_box_id;
        $this->meta_box_title             = $meta_box_title;
        $this->classic_editor             = $classic_editor;
        $this->hide_custom_fields_metabox = $hide_custom_fields_metabox;
    }
}
