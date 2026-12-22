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

use Carbon\Carbon;
use Flarum\Discussion\Discussion;
use Flarum\Post\Post;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

class ListsWhoRepliedTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('flarum-mentions', 'datlechin-who-replied');

        $this->prepareDatabase([
            User::class => [
                $this->normalUser(),
                ['id' => 3, 'username' => 'alice', 'email' => 'alice@machine.local', 'is_email_confirmed' => 1],
                ['id' => 4, 'username' => 'bob', 'email' => 'bob@machine.local', 'is_email_confirmed' => 1],
                ['id' => 5, 'username' => 'carol', 'email' => 'carol@machine.local', 'is_email_confirmed' => 1],
            ],
            Discussion::class => [
                ['id' => 1, 'title' => 'Cast iron', 'created_at' => Carbon::now(), 'last_posted_at' => Carbon::now(), 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 2],
                ['id' => 2, 'title' => 'Hidden', 'hidden_at' => Carbon::now(), 'created_at' => Carbon::now(), 'last_posted_at' => Carbon::now(), 'user_id' => 1, 'first_post_id' => 3, 'comment_count' => 1],
            ],
            Post::class => [
                ['id' => 1, 'number' => 1, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Seasoning a pan</p></t>'],
                ['id' => 2, 'number' => 2, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Another post</p></t>'],
                ['id' => 3, 'number' => 1, 'discussion_id' => 2, 'created_at' => Carbon::now(), 'user_id' => 1, 'type' => 'comment', 'content' => '<t><p>Hidden from members</p></t>'],
            ],
        ]);
    }

    /**
     * @return string[]
     */
    protected function allowedRepeatedQueries(): array
    {
        // Core's POST /api/posts loads the author several times.
        return ['from "users" where "users"."id" in'];
    }

    protected function reply(int $userId, string $content, int $discussionId = 1): ResponseInterface
    {
        return $this->send($this->request('POST', '/api/posts', [
            'authenticatedAs' => $userId,
            'json' => [
                'data' => [
                    'type' => 'posts',
                    'attributes' => ['content' => $content],
                    'relationships' => ['discussion' => ['data' => ['type' => 'discussions', 'id' => (string) $discussionId]]],
                ],
            ],
        ]));
    }

    /**
     * @param array<string, string> $filter
     * @return list<string>
     */
    protected function usernames(array $filter, ?int $actorId = 2): array
    {
        $response = $this->send(
            $this->request('GET', '/api/users', $actorId ? ['authenticatedAs' => $actorId] : [])
                ->withQueryParams(['filter' => $filter])
        );

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());

        $body = json_decode((string) $response->getBody(), true);

        return array_map(fn (array $user) => $user['attributes']['username'], $body['data']);
    }

    #[Test]
    public function lists_each_user_who_replied_once(): void
    {
        $this->assertSame(201, $this->reply(3, '@"normal"#p1 Use flaxseed oil.')->getStatusCode());
        $this->assertSame(201, $this->reply(4, '@"normal"#p1 Or lard.')->getStatusCode());
        $this->assertSame(201, $this->reply(1, '@"normal"#p1 First reply.')->getStatusCode());
        $this->assertSame(201, $this->reply(1, '@"normal"#p1 Second reply.')->getStatusCode());

        $usernames = $this->usernames(['repliedTo' => '1']);
        sort($usernames);

        $this->assertSame(['admin', 'alice', 'bob'], $usernames);
    }

    #[Test]
    public function leaves_out_users_who_replied_to_another_post(): void
    {
        $this->reply(3, '@"normal"#p1 Use flaxseed oil.');
        $this->reply(4, '@"normal"#p2 Different post.');

        $this->assertSame(['alice'], $this->usernames(['repliedTo' => '1']));
        $this->assertSame(['bob'], $this->usernames(['repliedTo' => '2']));
    }

    #[Test]
    public function a_reply_without_a_mention_does_not_count(): void
    {
        $this->reply(3, 'Just a reply.');

        $this->assertSame([], $this->usernames(['repliedTo' => '1']));
    }

    #[Test]
    public function a_hidden_reply_does_not_count(): void
    {
        $postId = json_decode((string) $this->reply(3, '@"normal"#p1 Use flaxseed oil.')->getBody(), true)['data']['id'];

        $response = $this->send($this->request('PATCH', "/api/posts/$postId", [
            'authenticatedAs' => 1,
            'json' => ['data' => ['type' => 'posts', 'id' => $postId, 'attributes' => ['isHidden' => true]]],
        ]));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame([], $this->usernames(['repliedTo' => '1']));
    }

    #[Test]
    public function replies_the_actor_cannot_see_do_not_count(): void
    {
        $this->prepareDatabase([
            Post::class => [
                ['id' => 4, 'number' => 2, 'discussion_id' => 2, 'created_at' => Carbon::now(), 'user_id' => 5, 'type' => 'comment', 'content' => '<r><POSTMENTION displayname="normal" id="1" number="1" discussionid="1">@"normal"#p1</POSTMENTION></r>'],
            ],
            'post_mentions_post' => [
                ['post_id' => 4, 'mentions_post_id' => 1],
            ],
        ]);

        $this->assertSame([], $this->usernames(['repliedTo' => '1']));
        $this->assertSame(['carol'], $this->usernames(['repliedTo' => '1'], 1));
    }

    #[Test]
    public function lists_nobody_for_a_post_the_actor_cannot_see(): void
    {
        $this->prepareDatabase([
            Post::class => [
                ['id' => 4, 'number' => 3, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => 5, 'type' => 'comment', 'content' => '<r><POSTMENTION displayname="admin" id="3" number="1" discussionid="2">@"admin"#p3</POSTMENTION></r>'],
            ],
            'post_mentions_post' => [
                ['post_id' => 4, 'mentions_post_id' => 3],
            ],
        ]);

        $this->assertSame([], $this->usernames(['repliedTo' => '3']));
        $this->assertSame(['carol'], $this->usernames(['repliedTo' => '3'], 1));
    }

    #[Test]
    public function the_filter_can_be_negated(): void
    {
        $this->reply(3, '@"normal"#p1 Use flaxseed oil.');

        $this->assertNotContains('alice', $this->usernames(['-repliedTo' => '1']));
        $this->assertContains('bob', $this->usernames(['-repliedTo' => '1']));
    }

    #[Test]
    public function rejects_a_value_that_is_not_an_id(): void
    {
        $response = $this->send(
            $this->request('GET', '/api/users', ['authenticatedAs' => 2])
                ->withQueryParams(['filter' => ['repliedTo' => 'abc']])
        );

        $this->assertSame(422, $response->getStatusCode());
    }

    #[Test]
    public function guests_without_the_search_users_permission_cannot_list(): void
    {
        $response = $this->send(
            $this->request('GET', '/api/users')->withQueryParams(['filter' => ['repliedTo' => '1']])
        );

        $this->assertSame(403, $response->getStatusCode());
    }

    #[Test]
    public function guests_with_the_search_users_permission_can_list(): void
    {
        $this->prepareDatabase([
            'group_permission' => [['permission' => 'searchUsers', 'group_id' => 2]],
        ]);

        $this->reply(3, '@"normal"#p1 Use flaxseed oil.');

        $this->assertSame(['alice'], $this->usernames(['repliedTo' => '1'], null));
    }
}
