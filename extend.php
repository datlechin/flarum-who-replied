<?php

/*
 * This file is part of datlechin/flarum-who-replied.
 *
 * Copyright (c) 2021 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\WhoReplied;

use Flarum\Extend;
use Flarum\Search\Database\DatabaseSearchDriver;
use Flarum\User\Search\UserSearcher;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->css(__DIR__.'/less/forum.less'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\Settings)
        ->default('datlechin-who-replied.limit', 5)
        ->resetWhen('datlechin-who-replied.limit', fn (mixed $value): bool => ! is_numeric($value) || (int) $value < 1)
        ->serializeToForum('whoRepliedLimit', 'datlechin-who-replied.limit', fn (mixed $value): int => is_numeric($value) ? (int) $value : 5),

    (new Extend\SearchDriver(DatabaseSearchDriver::class))
        ->addFilter(UserSearcher::class, Search\RepliedToFilter::class),
];
