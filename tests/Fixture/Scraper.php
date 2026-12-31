<?php

namespace Pilipinews\Website\Bmirror\Fixture;

use Pilipinews\Website\Bmirror\Scraper as BaseScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends BaseScraper
{
    /**
     * Returns the raw HTML of the specified link.
     *
     * @param string $link
     *
     * @return string
     */
    protected function request($link)
    {
        /** @var string */
        $html = file_get_contents(__DIR__ . '/Plates/post.json');

        return $html;
    }
}
