# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project follows Semantic Versioning where practical.

## [Unreleased]

### Added

- Composer packaging metadata (`composer.json`) for Magento 2 module distribution
- PHPUnit configuration (`phpunit.xml.dist`)
- Unit tests for GraphQL resolver URL normalization
- Project documentation in `README.md`
- Contributor guidelines in `CONTRIBUTING.md`
- `LICENSE` (Apache-2.0) and `NOTICE` files for attribution-friendly distribution
- Admin plugin that restores `thumbnail_image` preview rendering in the category form for legacy relative paths

### Changed

- Refactored data patch for better readability and maintainability
- Hardened GraphQL thumbnail URL resolver to handle more path formats and edge cases

## [1.0.0] - 2026-02-26

### Added

- Magento 2 module `Nacento_CategoryThumbnail`
- Category EAV attribute `thumbnail_image`
- Admin category form image uploader field
- GraphQL field `CategoryTree.thumbnail_image_url`
- URL resolver for category thumbnail values
