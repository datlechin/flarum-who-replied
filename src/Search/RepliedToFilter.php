<?php

/*
 * This file is part of datlechin/flarum-who-replied.
 *
 * Copyright (c) 2021 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\WhoReplied\Search;

use Flarum\Post\Post;
use Flarum\Search\Database\DatabaseSearchState;
use Flarum\Search\Filter\FilterInterface;
use Flarum\Search\SearchState;
use Flarum\Search\ValidateFilterTrait;
use Illuminate\Database\Query\Builder;

/**
 * @implements FilterInterface<DatabaseSearchState>
 */
class RepliedToFilter implements FilterInterface
{
    use ValidateFilterTrait;

    public function getFilterKey(): string
    {
        return 'repliedTo';
    }

    public function filter(SearchState $state, string|array $value, bool $negate): void
    {
        $ids = $this->asKey($value, new Post);
        $actor = $state->getActor();

        $state->getQuery()->whereIn('id', Post::whereVisibleTo($actor)
            ->whereIn('posts.id', fn (Builder $query) => $query
                ->select('post_mentions_post.post_id')
                ->from('post_mentions_post')
                ->whereIn('post_mentions_post.mentions_post_id', Post::whereVisibleTo($actor)
                    ->whereIn('posts.id', $ids)
                    ->select('posts.id')))
            ->whereNotNull('posts.user_id')
            ->select('posts.user_id'), 'and', $negate);
    }
}
