# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- `filter[repliedTo]` on `/api/users`, for the users who replied to a post.

### Changed

- **Breaking:** Requires Flarum 2.0 and PHP 8.2.
- **Breaking:** Requires Mentions.
- **Breaking:** The button is only shown to users with the Search users permission. Guests do not have it by default.
- **Breaking:** The forum attribute `datlechin-who-replied.limit` is renamed to `whoRepliedLimit`.
- The setting counts replies, as its label said. It counted distinct users before.
- The list is loaded from the API, 20 users at a time.
- An empty or invalid setting resets to the default of 5.

### Fixed

- The button was not shown when the setting was above 4, because Mentions loads at most 4 replies with a post.
- The list only had the users from the replies loaded with the post.
- Discussion pages threw an error when Mentions was disabled.

## [1.0.0] - 2021-12-11

### Added

- Initial release.

[Unreleased]: https://github.com/datlechin/flarum-who-replied/compare/v1.0.0...HEAD
[1.0.0]: https://github.com/datlechin/flarum-who-replied/releases/tag/v1.0.0
