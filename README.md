# Business Mirror

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

A crawler and scraper for the [Business Mirror](https://businessmirror.com.ph/) website.

## Installation

Install `Business Mirror` via [Composer](https://getcomposer.org/):

``` bash
$ composer require pilipinews/bmirror
```

## Basic usage

```php
use Pilipinews\Website\Bmirror\Crawler;
use Pilipinews\Website\Bmirror\Scraper;

$crawler = new Crawler();
$links = $crawler->crawl(); // array of article URLs

$scraper = new Scraper();
$article = $scraper->scrape($links[0]);

echo $article->getTitle(); // the article title
echo $article->getBody();  // the article body
echo $article->getPost();  // title + body, ready to post
```

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/pilipinews/bmirror/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/pilipinews/bmirror?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/pilipinews/bmirror.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/pilipinews/bmirror.svg?style=flat-square

[link-build]: https://github.com/pilipinews/bmirror/actions
[link-changelog]: https://github.com/pilipinews/bmirror/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/pilipinews/bmirror/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/pilipinews/bmirror
[link-downloads]: https://packagist.org/packages/pilipinews/bmirror
[link-license]: https://github.com/pilipinews/bmirror/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/pilipinews/bmirror