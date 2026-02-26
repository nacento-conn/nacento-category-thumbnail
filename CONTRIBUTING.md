# Contributing

Thanks for contributing to `Nacento_CategoryThumbnail`.

This is a small Magento 2 module, so contributions should stay focused, predictable, and backward-compatible unless a breaking change is explicitly discussed first.

## Scope

Good contributions include:

- Bug fixes
- Tests (unit/integration)
- Documentation improvements
- Compatibility fixes for supported Magento/PHP versions
- Small performance or maintainability improvements

Please open an issue (or describe the problem clearly in a PR) before submitting large changes.

## Development Setup

### Option 1: Work as `app/code` module (Magento instance)

Copy the module into:

```bash
app/code/Nacento/CategoryThumbnail
```

Then run:

```bash
bin/magento module:enable Nacento_CategoryThumbnail
bin/magento setup:upgrade
bin/magento cache:flush
```

### Option 2: Work from this repository directly

Install dev dependencies:

```bash
composer install
```

Run unit tests:

```bash
vendor/bin/phpunit -c phpunit.xml.dist
```

## Coding Guidelines

- Use strict types in PHP files
- Keep the module focused on category thumbnail functionality
- Prefer small, testable methods
- Preserve backward compatibility for GraphQL field behavior when possible
- Avoid adding Magento preferences/plugins unless necessary

## Testing Expectations

For code changes:

- Add or update unit tests when behavior changes
- Manually verify category admin upload flow in Magento when touching admin UI or setup patch code
- Manually verify GraphQL responses when touching schema/resolver logic

Suggested manual checks:

- Category form shows `Thumbnail Image` field
- Image upload/save works
- `thumbnail_image_url` returns expected URL for:
  - absolute URL
  - `/media/...`
  - `media/...`
  - `catalog/category/...`
  - empty value

## Pull Request Checklist

- Code is focused and minimal
- Tests added/updated (if applicable)
- README updated (if user-facing behavior changed)
- CHANGELOG updated under `Unreleased`
- No unrelated formatting-only changes

## Commit Message Style (recommended)

Examples:

- `fix: normalize media paths in category thumbnail resolver`
- `test: add resolver cases for protocol-relative URLs`
- `docs: expand installation and GraphQL usage`

## Release Process (maintainer)

1. Update `CHANGELOG.md` (`Unreleased` -> new version/date)
2. Tag a release (for example `v1.0.1`)
3. Push tags
4. Publish/update package in Composer registry (Packagist/private registry)

## Security / Responsible Disclosure

If you find a security issue, avoid public disclosure in the first report. Contact the maintainer privately if possible and include:

- Affected version(s)
- Impact
- Reproduction steps
- Suggested fix (optional)
