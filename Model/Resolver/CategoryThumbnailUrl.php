<?php
declare(strict_types=1);

namespace Nacento\CategoryThumbnail\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

class CategoryThumbnailUrl implements ResolverInterface
{
    private StoreManagerInterface $storeManager;

    public function __construct(
        StoreManagerInterface $storeManager
    ) {
        $this->storeManager = $storeManager;
    }

    /**
     * @inheritdoc
     */
    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        ?array $value = null,
        ?array $args = null
    ) {
        if (!$value || !array_key_exists('thumbnail_image', $value)) {
            return null;
        }

        $thumb = trim((string) $value['thumbnail_image']);
        if ($thumb === '') {
            return null;
        }

        if ($this->isAbsoluteUrl($thumb) || str_starts_with($thumb, '//')) {
            return $thumb;
        }

        $webBaseUrl = $this->getBaseUrl(UrlInterface::URL_TYPE_WEB);
        if (str_starts_with($thumb, '/')) {
            return $webBaseUrl . $thumb;
        }

        $normalized = ltrim($thumb, '/');
        if (str_starts_with($normalized, 'media/')) {
            return $webBaseUrl . '/' . $normalized;
        }

        return $this->getBaseUrl(UrlInterface::URL_TYPE_MEDIA) . '/' . $normalized;
    }

    private function isAbsoluteUrl(string $value): bool
    {
        return (bool) preg_match('#^https?://#i', $value);
    }

    private function getBaseUrl(string $urlType): string
    {
        return rtrim($this->storeManager->getStore()->getBaseUrl($urlType), '/');
    }
}
