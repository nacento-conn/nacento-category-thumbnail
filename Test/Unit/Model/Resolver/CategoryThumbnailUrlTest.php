<?php
declare(strict_types=1);

namespace Nacento\CategoryThumbnail\Test\Unit\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\UrlInterface;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use Nacento\CategoryThumbnail\Model\Resolver\CategoryThumbnailUrl;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class CategoryThumbnailUrlTest extends TestCase
{
    private StoreManagerInterface&MockObject $storeManager;
    private StoreInterface&MockObject $store;
    private CategoryThumbnailUrl $resolver;
    private Field&MockObject $field;
    private ResolveInfo&MockObject $resolveInfo;

    protected function setUp(): void
    {
        parent::setUp();

        $this->storeManager = $this->createMock(StoreManagerInterface::class);
        $this->store = $this->createMock(StoreInterface::class);
        $this->field = $this->createMock(Field::class);
        $this->resolveInfo = $this->createMock(ResolveInfo::class);

        $this->storeManager
            ->method('getStore')
            ->willReturn($this->store);

        $this->store
            ->method('getBaseUrl')
            ->willReturnMap([
                [UrlInterface::URL_TYPE_WEB, 'https://example.test/'],
                [UrlInterface::URL_TYPE_MEDIA, 'https://example.test/media/'],
            ]);

        $this->resolver = new CategoryThumbnailUrl($this->storeManager);
    }

    /**
     * @dataProvider resolveProvider
     *
     * @param array<string, mixed>|null $value
     */
    public function testResolveReturnsExpectedThumbnailUrl(?array $value, ?string $expected): void
    {
        $result = $this->resolver->resolve(
            $this->field,
            null,
            $this->resolveInfo,
            $value,
            null
        );

        self::assertSame($expected, $result);
    }

    /**
     * @return iterable<string, array{0: array<string, mixed>|null, 1: string|null}>
     */
    public function resolveProvider(): iterable
    {
        yield 'null value payload' => [null, null];
        yield 'missing thumbnail_image key' => [['id' => 10], null];
        yield 'empty thumbnail string' => [['thumbnail_image' => ''], null];
        yield 'whitespace thumbnail string' => [['thumbnail_image' => '   '], null];
        yield 'absolute http url unchanged' => [['thumbnail_image' => 'http://cdn.test/image.jpg'], 'http://cdn.test/image.jpg'];
        yield 'absolute https url unchanged' => [['thumbnail_image' => 'https://cdn.test/image.jpg'], 'https://cdn.test/image.jpg'];
        yield 'protocol relative url unchanged' => [['thumbnail_image' => '//cdn.test/image.jpg'], '//cdn.test/image.jpg'];
        yield 'root media path uses web base' => [['thumbnail_image' => '/media/catalog/category/a.jpg'], 'https://example.test/media/catalog/category/a.jpg'];
        yield 'root non media path uses web base' => [['thumbnail_image' => '/custom/path/image.jpg'], 'https://example.test/custom/path/image.jpg'];
        yield 'relative media path avoids duplicate media segment' => [['thumbnail_image' => 'media/catalog/category/a.jpg'], 'https://example.test/media/catalog/category/a.jpg'];
        yield 'legacy category relative path uses media base' => [['thumbnail_image' => 'catalog/category/a.jpg'], 'https://example.test/media/catalog/category/a.jpg'];
        yield 'relative value trims whitespace before resolving' => [['thumbnail_image' => ' catalog/category/b.jpg '], 'https://example.test/media/catalog/category/b.jpg'];
    }
}
