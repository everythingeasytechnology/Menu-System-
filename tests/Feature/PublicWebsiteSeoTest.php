<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteSeoTest extends TestCase
{
    use RefreshDatabase;

    private const ORIGIN = 'https://smartmenu.everythingeasy.in';

    public function test_homepage_has_valid_schema_and_consistent_canonical(): void
    {
        foreach (['/', '/?utm_source=seo_audit'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $xpath = $this->assertMetadata($html, self::ORIGIN.'/');

            $schema = json_decode($xpath->query('//script[@type="application/ld+json"]')->item(0)->textContent, true, 512, JSON_THROW_ON_ERROR);
            $this->assertSame('https://schema.org', $schema['@context']);
            $this->assertSame(['Organization', 'WebSite', 'WebApplication'], array_column($schema['@graph'], '@type'));
            $this->assertStringNotContainsString('<?php', json_encode($schema, JSON_UNESCAPED_SLASHES));
        }
    }

    public function test_sitemap_only_contains_canonical_marketing_pages(): void
    {
        $sitemap = simplexml_load_file(public_path('sitemap.xml'), options: LIBXML_NONET);
        $urls = [];
        $titles = [];
        $descriptions = [];
        $home = $this->get('/')->assertOk()->getContent();

        foreach ($sitemap->url as $entry) {
            $url = (string) $entry->loc;
            $this->assertStringStartsWith(self::ORIGIN.'/', $url);
            $this->assertNotContains($url, $urls);
            $urls[] = $url;

            $path = parse_url($url, PHP_URL_PATH);
            $this->assertNotEmpty($path);
            $this->assertStringEndsWith('/', $path);
            $html = $path === '/' ? $home : file_get_contents(public_path(trim($path, '/').'/index.html'));
            $xpath = $this->assertMetadata($html, $url);
            $title = $xpath->evaluate('string(//title)');
            $description = $xpath->evaluate('string(//meta[@name="description"]/@content)');
            $this->assertNotContains($title, $titles);
            $this->assertNotContains($description, $descriptions);
            $titles[] = $title;
            $descriptions[] = $description;

            if ($path !== '/') {
                $schema = json_decode($xpath->query('//script[@type="application/ld+json"]')->item(0)->textContent, true, 512, JSON_THROW_ON_ERROR);
                $this->assertSame('https://schema.org', $schema['@context']);
                $this->assertSame($url, $schema['@graph'][0]['url']);
            }
        }

        $this->assertContains(self::ORIGIN.'/', $urls);
        $this->assertContains(self::ORIGIN.'/qr-table-ordering/', $urls);
        $this->assertNotContains(self::ORIGIN.'/login', $urls);
        $this->assertNotContains(self::ORIGIN.'/register', $urls);
        $this->assertStringContainsString('Sitemap: '.self::ORIGIN.'/sitemap.xml', file_get_contents(public_path('robots.txt')));
    }

    private function assertMetadata(string $html, string $url): DOMXPath
    {
        $document = new DOMDocument();
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $this->assertSame(1, $xpath->query('//h1')->length);
        $this->assertSame(1, $xpath->query('//link[@rel="canonical"]')->length);
        $this->assertSame($url, $xpath->evaluate('string(//link[@rel="canonical"]/@href)'));
        $this->assertSame($url, $xpath->evaluate('string(//meta[@property="og:url"]/@content)'));
        $this->assertStringContainsString('index, follow', $xpath->evaluate('string(//meta[@name="robots"]/@content)'));
        $this->assertNotEmpty($xpath->evaluate('string(//title)'));
        $this->assertNotEmpty($xpath->evaluate('string(//meta[@name="description"]/@content)'));

        return $xpath;
    }
}
