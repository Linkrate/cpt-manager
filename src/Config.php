<?php

namespace LINKRATE\CPT;

/**
 * Configuration object describing a custom post type.
 *
 * It encapsulates basic properties like:
 * - post type slug
 * - singular and plural labels
 * - supported features
 * - custom arguments and labels for register_post_type().
 */
class Config
{
    public string $post_type;
    public string $singular;
    public string $plural;

    /** @var string[] List of supported features (e.g. title, editor, thumbnail). */
    public array $supports = ['title', 'editor', 'thumbnail'];

    /** @var string Dashicons class name for the CPT menu icon. */
    public string $menu_icon = 'dashicons-admin-post';

    /** @var array Additional arguments passed to register_post_type(). */
    public array $args = [];

    /** @var array Additional label overrides for register_post_type(). */
    public array $labels = [];

    /**
     * Config constructor.
     *
     * @param string      $post_type Post type slug (e.g. 'review').
     * @param string|null $singular  Singular label (e.g. 'Review'). Defaults to ucfirst($post_type).
     * @param string|null $plural    Plural label (e.g. 'Reviews'). Defaults to singular + 's'.
     */
    public function __construct(string $post_type, ?string $singular = null, ?string $plural = null)
    {
        $this->post_type = $post_type;
        $this->singular  = $singular ?: ucfirst($post_type);
        $this->plural    = $plural   ?: $this->singular . 's';
    }

    /**
     * Set the supported features list for this post type.
     *
     * @param string[] $supports Supported features (e.g. ['title', 'editor', 'thumbnail']).
     * @return $this
     */
    public function setSupports(array $supports): self
    {
        $this->supports = $supports;
        return $this;
    }

    /**
     * Set the Dashicons menu icon for this post type.
     *
     * @param string $menu_icon Dashicons class name.
     * @return $this
     */
    public function setMenuIcon(string $menu_icon): self
    {
        $this->menu_icon = $menu_icon;
        return $this;
    }

    /**
     * Merge additional arguments into the CPT registration arguments.
     *
     * @param array $args Additional arguments for register_post_type().
     * @return $this
     */
    public function setArgs(array $args): self
    {
        $this->args = array_merge($this->args, $args);
        return $this;
    }

    /**
     * Override or extend the automatically generated labels.
     *
     * @param array $labels Array of label overrides (e.g. ['add_new_item' => 'Add New Review']).
     * @return $this
     */
    public function setLabels(array $labels): self
    {
        $this->labels = $labels;
        return $this;
    }
}
