<?php
declare(strict_types=1);

namespace NexoraPulse\Services;

defined('ABSPATH') || exit;

/**
 * Per-post values Pulse shares with Nexora Engine's SEO editor.
 *
 * Pulse keeps its own copy in `_ncx_seo_data`. Engine Pro reads and writes
 * `_nexeng_seo_data`, so the overlapping fields are mirrored there while
 * Engine Pro is active.
 */
final class PostSeoMeta
{
    private const PULSE_KEY  = '_ncx_seo_data';
    private const ENGINE_KEY = '_nexeng_seo_data';
    private const SHARED     = ['og_title', 'og_desc', 'og_image'];

    /** @return array<string, mixed> */
    public static function shared(int $post_id): array
    {
        $data = (array) (get_post_meta($post_id, self::PULSE_KEY, true) ?: []);
        if (SeoEnvironment::engine_active()) {
            $engine = (array) (get_post_meta($post_id, self::ENGINE_KEY, true) ?: []);
            $data   = array_merge($data, array_filter(array_intersect_key($engine, array_flip(self::SHARED))));
        }
        return $data;
    }

    /** @param array<string, mixed> $data */
    public static function share(int $post_id, array $data): void
    {
        update_post_meta($post_id, self::PULSE_KEY, $data);
        if (SeoEnvironment::engine_active()) {
            $engine = (array) (get_post_meta($post_id, self::ENGINE_KEY, true) ?: []);
            update_post_meta($post_id, self::ENGINE_KEY, array_merge($engine, array_intersect_key($data, array_flip(self::SHARED))));
        }
    }
}
