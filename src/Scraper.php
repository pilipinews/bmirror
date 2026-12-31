<?php

namespace Pilipinews\Website\Bmirror;

use Pilipinews\Common\Article;
use Pilipinews\Common\Parser;
use Pilipinews\Common\ScraperInterface;
use Pilipinews\Common\AbstractScraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Scraper extends AbstractScraper implements ScraperInterface
{
    /**
     * @var string
     */
    protected $api = 'https://businessmirror.com.ph/wp-json/wp/v2/posts';

    /**
     * @var string[]
     */
    protected $removables = array('.busin-entity-placement', '.td-a-rec', '.addtoany_share_save_container');

    /**
     * Returns the contents of an article.
     *
     * @param string $link
     *
     * @return \Pilipinews\Common\Article
     */
    public function scrape($link)
    {
        $slug = $this->slug($link);

        $url = $this->api . '?slug=' . $slug . '&_fields=title,content';

        $json = json_decode($this->request($url), true);

        $title = '';

        $content = '';

        if (is_array($json) && isset($json[0]) && is_array($json[0]))
        {
            $post = $json[0];

            if (is_array($post['title']) && is_string($post['title']['rendered']))
            {
                $title = $post['title']['rendered'];
            }

            if (is_array($post['content']) && is_string($post['content']['rendered']))
            {
                $content = $post['content']['rendered'];
            }
        }

        $title = Parser::toMarkdown($title);

        $content = str_replace('&nbsp;', ' ', $content);

        $position = strpos($content, 'Image credits:');

        if ($position !== false)
        {
            $content = substr($content, 0, $position);
        }

        $this->dom = Parser::newDom($content);

        $this->remove($this->removables);

        $body = $this->body('body');

        $body = $this->image($body);

        $html = $this->html($body);

        return new Article($title, $html, $link);
    }

    /**
     * Converts lazy loaded image elements into readable strings.
     *
     * @param \Symfony\Component\DomCrawler\Crawler $dom
     *
     * @return \Symfony\Component\DomCrawler\Crawler
     */
    protected function image($dom)
    {
        $dom->filter('img')->each(function ($node)
        {
            /** @var \Symfony\Component\DomCrawler\Crawler $node */
            $item = $node->getNode(0);

            if (! $item instanceof \DOMElement)
            {
                return; // @codeCoverageIgnore
            }

            $source = $item->getAttribute('data-pk-src');

            if ($source !== '')
            {
                $item->setAttribute('src', $source);
            }
        });

        return $dom;
    }

    /**
     * Returns the article slug from the given link.
     *
     * @param string $link
     *
     * @return string
     */
    protected function slug($link)
    {
        $parts = explode('/', rtrim($link, '/'));

        return end($parts);
    }
}
