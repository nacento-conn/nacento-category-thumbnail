<?php
declare(strict_types=1);

namespace Nacento\CategoryThumbnail\Plugin\Adminhtml;

use Magento\Catalog\Model\Category\DataProvider;
use Magento\Catalog\Model\Category\FileInfo;
use Magento\Framework\UrlInterface;
use Magento\Store\Model\StoreManagerInterface;

class CategoryThumbnailPreviewPlugin
{
    public function __construct(
        private readonly FileInfo $fileInfo,
        private readonly StoreManagerInterface $storeManager
    ) {
    }

    public function afterGetData(DataProvider $subject, array $result): array
    {
        $category = $subject->getCurrentCategory();
        if (!$category || !$category->getId()) {
            return $result;
        }

        $categoryId = (int) $category->getId();
        if (!isset($result[$categoryId])) {
            return $result;
        }

        $existing = $result[$categoryId]['thumbnail_image'] ?? null;
        if (is_array($existing) && isset($existing[0]['url'])) {
            return $result;
        }

        $rawValue = $category->getData('thumbnail_image');
        if (!is_string($rawValue) || $rawValue === '') {
            return $result;
        }

        $normalizedValue = $this->normalizeThumbnailPath($rawValue);
        if (!$this->fileInfo->isExist($normalizedValue)) {
            return $result;
        }

        $stat = $this->fileInfo->getStat($normalizedValue);
        $mime = $this->fileInfo->getMimeType($normalizedValue);

        $result[$categoryId]['thumbnail_image'] = [[
            'name' => basename($rawValue),
            'url' => $this->buildPreviewUrl($normalizedValue),
            'size' => $stat['size'] ?? 0,
            'type' => $mime
        ]];

        return $result;
    }

    private function normalizeThumbnailPath(string $value): string
    {
        if (str_starts_with($value, '/media/catalog/category/')) {
            return $value;
        }

        if (str_starts_with($value, '/media/.renditions/catalog/category/')) {
            return str_replace('/media/.renditions/catalog/category/', '/media/catalog/category/', $value);
        }

        if (str_starts_with($value, 'catalog/category/')) {
            return '/media/' . $value;
        }

        if (str_starts_with($value, '/catalog/category/')) {
            return '/media' . $value;
        }

        if (str_starts_with($value, '/.renditions/catalog/category/')) {
            return '/media' . str_replace('/.renditions/catalog/category/', '/catalog/category/', $value);
        }

        return '/media/catalog/category/' . ltrim($value, '/');
    }

    private function buildPreviewUrl(string $normalizedValue): string
    {
        $mediaBaseUrl = rtrim(
            $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA),
            '/'
        );
        $relativePath = preg_replace('#^/media/#', '', $normalizedValue) ?? ltrim($normalizedValue, '/');

        return $mediaBaseUrl . '/' . ltrim($relativePath, '/');
    }
}
