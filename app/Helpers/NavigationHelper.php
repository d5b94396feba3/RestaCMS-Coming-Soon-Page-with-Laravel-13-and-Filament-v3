<?php

namespace App\Helpers;

use App\Models\Page;

class NavigationHelper
{
    /**
     * Get pre-formatted options for navigation links.
     */
    public static function getLinkOptions(): array
    {
        $options = [
            'System Routes & Anchors' => [
                '/'              => 'Homepage (/)',
                '/#menu'         => 'Menu Section (/#menu)',
                '/#order'        => 'Online Order Section (/#order)',
                '/contact-hours' => 'Contact & Hours (/contact-hours)',
            ],
            'CMS Pages' => [],
            'Custom' => [
                'custom' => 'Custom External URL / Anchor',
            ],
        ];

        // Fetch all published CMS pages dynamically from database
        if (class_exists(Page::class)) {
            $pages = Page::where('status', 'published')->pluck('title', 'slug');
            foreach ($pages as $slug => $title) {
                $options['CMS Pages']["/{$slug}"] = "{$title} (/{$slug})";
            }
        }

        return $options;
    }
}