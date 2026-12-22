<?php

/*
 * This file is part of datlechin/flarum-who-replied.
 *
 * Copyright (c) 2021 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\WhoReplied\Tests\integration;

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class LimitSettingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('flarum-mentions', 'datlechin-who-replied');
    }

    protected function forumLimit(): mixed
    {
        $body = json_decode((string) $this->send($this->request('GET', '/api'))->getBody(), true);

        return $body['data']['attributes']['whoRepliedLimit'];
    }

    protected function save(string $value): void
    {
        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => ['datlechin-who-replied.limit' => $value],
        ]));

        $this->assertSame(204, $response->getStatusCode());
    }

    #[Test]
    public function defaults_to_five(): void
    {
        $this->assertSame(5, $this->forumLimit());
    }

    #[Test]
    public function serializes_the_saved_value_as_an_integer(): void
    {
        $this->save('3');

        $this->assertSame(3, $this->forumLimit());
    }

    #[Test]
    public function keeps_a_value_saved_by_the_previous_version(): void
    {
        $this->setting('datlechin-who-replied.limit', '12');

        $this->assertSame(12, $this->forumLimit());
    }

    #[Test]
    #[DataProvider('invalidValues')]
    public function an_invalid_value_resets_to_the_default(string $value): void
    {
        $this->save('3');
        $this->save($value);

        $this->assertFalse($this->database()->table('settings')->where('key', 'datlechin-who-replied.limit')->exists());
        $this->assertSame(5, $this->forumLimit());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidValues(): array
    {
        return [
            'empty' => [''],
            'zero' => ['0'],
            'negative' => ['-1'],
            'text' => ['abc'],
        ];
    }
}
