<?php

namespace Pilipinews\Website\Bmirror;

use Pilipinews\Website\Bmirror\Fixture\Scraper;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ScraperTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Bmirror\Fixture\Scraper
     */
    protected $self;

    /**
     * Initializes the scraper instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Scraper;
    }

    /**
     * Tests ScraperInterface::scrape.
     *
     * @return void
     */
    public function test_passed_if_article_is_scraped()
    {
        $actual = $this->self->scrape('https://businessmirror.com.ph/2020/01/01/hello-world/')->getPost();

        $this->assertTrue(strpos($actual, 'HELLO WORLD') !== false);

        $this->assertTrue(strpos($actual, 'Lorem ipsum dolor.') !== false);

        $this->assertTrue(strpos($actual, 'PHOTO: https://x/a.jpg') !== false);
    }
}
