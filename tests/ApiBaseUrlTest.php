<?php

namespace Mobbex\Tests;

/**
 * MOBBEX_API_URL lets a test store point to a QA backend (DEV-2236). Production stores never set it.
 */
class ApiBaseUrlTest extends \PHPUnit\Framework\TestCase
{
    protected function tearDown(): void
    {
        putenv('MOBBEX_API_URL');
    }

    public function testDefaultsToProduction()
    {
        putenv('MOBBEX_API_URL');
        $this->assertSame('https://api.mobbex.com', \Mobbex\Api::getBaseUrl());

        putenv('MOBBEX_API_URL=   ');
        $this->assertSame('https://api.mobbex.com', \Mobbex\Api::getBaseUrl());
    }

    public function testUsesTheEnvironmentHost()
    {
        putenv('MOBBEX_API_URL=https://api-qa-1.qa.sugadev/');
        $this->assertSame('https://api-qa-1.qa.sugadev', \Mobbex\Api::getBaseUrl());
    }

    public function testInitSetsTheRequestBase()
    {
        putenv('MOBBEX_API_URL=https://api-qa-1.qa.sugadev');
        \Mobbex\Api::init('key', 'token');
        $this->assertSame('https://api-qa-1.qa.sugadev/p/', \Mobbex\Api::$apiUrl);

        putenv('MOBBEX_API_URL');
        \Mobbex\Api::init('key', 'token');
        $this->assertSame('https://api.mobbex.com/p/', \Mobbex\Api::$apiUrl);
    }

    /**
     * @dataProvider invalidUrlProvider
     */
    public function testRejectsInvalidUrls($url)
    {
        putenv("MOBBEX_API_URL=$url");
        $this->expectException(\Mobbex\Exception::class);
        \Mobbex\Api::getBaseUrl();
    }

    public function invalidUrlProvider(): array
    {
        return [
            'http'         => ['http://api-qa-1.qa.sugadev'],
            'with a path'  => ['https://api-qa-1.qa.sugadev/p'],
            'not a url'    => ['api-qa-1.qa.sugadev'],
        ];
    }
}
