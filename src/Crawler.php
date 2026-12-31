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
        $json = json_decode($this->request($this->link), true);

        $items = array();

        if (is_array($json))
        {
            foreach ($json as $item)
            {
                if (is_array($item) && is_string($item['link']))
                {
                    $items[] = $item['link'];
                }
            }
        }

        return $items;
    }
}
