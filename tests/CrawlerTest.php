<?php

namespace Pilipinews\Website\Bmirror;

use Pilipinews\Website\Bmirror\Fixture\Crawler;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class CrawlerTest extends Testcase
{
    /**
     * @var \Pilipinews\Website\Bmirror\Fixture\Crawler
     */
    protected $self;

    /**
     * Initializes the crawler instance.
     *
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Crawler;
    }

    /**
     * Tests CrawlerInterface::crawl.
     *
     * @return void
     */
    public function test_passed_if_links_are_crawled()
    {
        $expect = array(
            'https://businessmirror.com.ph/1',
            'https://businessmirror.com.ph/2',
        );

        $actual = $this->self->crawl();

        $this->assertEquals($expect, $actual);
    }
}
