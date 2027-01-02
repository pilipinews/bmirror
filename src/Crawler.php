<?php

namespace Pilipinews\Website\Bmirror;

use Pilipinews\Common\AbstractCrawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Crawler extends AbstractCrawler
{
    /**
     * @var string
     */
    protected $link = 'https://businessmirror.com.ph/wp-json/wp/v2/posts?per_page=20&_fields=link';

    /**
     * Returns an array of articles to scrape.
     *
     * @return string[]
     */
    public function crawl()
    {
        $html = $this->request($this->link);

        $items = $this->decode($html);

        return $this->pluck($items, 'link');
    }
}
