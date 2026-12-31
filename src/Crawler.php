<?php

namespace Pilipinews\Website\Bmirror;

use Pilipinews\Common\AbstractCrawler;
use Pilipinews\Common\Input;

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
        $data = $this->request($this->link);

        $json = json_decode($data, true);

        $items = array();

        if (is_array($json))
        {
            foreach ($json as $item)
            {
                $data = is_array($item) ? $item : array();

                $input = new Input($data);

                $link = $input->asStr('link');

                if ($link !== null)
                {
                    $items[] = $link;
                }
            }
        }

        return $items;
    }
}
