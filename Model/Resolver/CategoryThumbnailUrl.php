<?php
declare(strict_types=1);

namespace Nacento\CategoryThumbnail\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\UrlInterface;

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
        // Aquí 'thumbnail_image' ja ve del CategoryTree (valor cru)
        if (!$value || empty($value['thumbnail_image'])) {
            return null;
        }

        $thumb = (string)$value['thumbnail_image'];

        // Si ja és una URL absoluta, la retornem tal qual
        if (preg_match('#^https?://#i', $thumb)) {
            return $thumb;
        }

        // Base URL "web" (https://magentonewume.nacento.com)
        $baseUrl = rtrim(
            $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_WEB),
            '/'
        );

        // Si comença per "/media/..." només cal posar-hi el domini davant
        if (strpos($thumb, '/') === 0) {
            return $baseUrl . $thumb;
        }

        // Cas antic "catalog/category/xyz.jpg"
        $mediaBase = rtrim(
            $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA),
            '/'
        );

        return $mediaBase . '/' . ltrim($thumb, '/');
    }
}
