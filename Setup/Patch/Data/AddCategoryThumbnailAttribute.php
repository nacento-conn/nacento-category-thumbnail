<?php
declare(strict_types=1);

namespace Nacento\CategoryThumbnail\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Category\Attribute\Backend\Image as CategoryImageBackend;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddCategoryThumbnailAttribute implements DataPatchInterface
{
    private const ATTRIBUTE_CODE = 'thumbnail_image';
    private const ATTRIBUTE_LABEL = 'Thumbnail Image';

    private ModuleDataSetupInterface $moduleDataSetup;
    private EavSetupFactory $eavSetupFactory;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create([
            'setup' => $this->moduleDataSetup
        ]);

        $entityTypeId = $eavSetup->getEntityTypeId(Category::ENTITY);

        // Idempotent patch: skip creation when the attribute already exists.
        $attribute = $eavSetup->getAttribute($entityTypeId, self::ATTRIBUTE_CODE);
        if (!$attribute) {
            $eavSetup->addAttribute(
                Category::ENTITY,
                self::ATTRIBUTE_CODE,
                $this->getAttributeConfig()
            );
        }

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }

    /**
     * @return array<string, int|string|bool>
     */
    private function getAttributeConfig(): array
    {
        return [
            'type' => 'varchar',
            'label' => self::ATTRIBUTE_LABEL,
            'input' => 'image',
            'backend' => CategoryImageBackend::class,
            'required' => false,
            'sort_order' => 35,
            'global' => ScopedAttributeInterface::SCOPE_STORE,
            'group' => 'Content',
            'visible' => true,
            'user_defined' => true,
            'visible_on_front' => false,
            'is_html_allowed_on_front' => false,
        ];
    }
}
