# Who Replied

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-who-replied.svg)](https://packagist.org/packages/datlechin/flarum-who-replied) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-who-replied.svg)](https://packagist.org/packages/datlechin/flarum-who-replied) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Shows the users who replied to a post.

![The See who replied button under a post](screenshots/post.png)

## Features

- Adds a "See who replied" button under posts with at least a set number of replies.
- The button opens a list of the users who replied, each linked to their profile. Each user is listed once.
- A reply is a post that mentions the post, the same as in Mentions' "replied to this".
- Replies the user cannot see are not counted.
- The button is shown to users with the **Search users** permission. By default that is members, not guests.

![The list of users who replied](screenshots/modal.png)

## Installation

Requires Flarum 2.0, PHP 8.2 and the Mentions extension.

```sh
composer require datlechin/flarum-who-replied:"*"
```

## Updating

```sh
composer update datlechin/flarum-who-replied:"*"
php flarum migrate
php flarum cache:clear
```

## Settings

| Setting | Default | Description |
| --- | --- | --- |
| Minimum replies | 5 | Posts with at least this many replies show the "See who replied" button. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-who-replied)
- [GitHub](https://github.com/datlechin/flarum-who-replied)
