<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Test\Unit\Model;

use Kodano\MobileCoupon\Model\MobileCouponValidator;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\DB\Select;
use Magento\Framework\Exception\LocalizedException;
use Magento\SalesRule\Model\ResourceModel\Rule\Collection;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class MobileCouponValidatorTest extends TestCase
{
    private MobileCouponValidator $validator;
    private HttpRequest|MockObject $requestMock;
    private CollectionFactory|MockObject $collectionFactoryMock;
    private Collection|MockObject $collectionMock;
    private Select|MockObject $selectMock;

    protected function setUp(): void
    {
        $this->requestMock = $this->createMock(HttpRequest::class);
        $this->collectionFactoryMock = $this->createMock(CollectionFactory::class);
        $this->collectionMock = $this->createMock(Collection::class);
        $this->selectMock = $this->createMock(Select::class);

        $this->collectionFactoryMock->method('create')->willReturn($this->collectionMock);
        $this->collectionMock->method('getSelect')->willReturn($this->selectMock);
        $this->collectionMock->method('getTable')->willReturn('salesrule_coupon');
        $this->selectMock->method('join')->willReturnSelf();
        $this->selectMock->method('where')->willReturnSelf();

        $this->validator = new MobileCouponValidator(
            $this->requestMock,
            $this->collectionFactoryMock
        );
    }

    public function testNonMobileCouponPassesValidation(): void
    {
        $this->collectionMock->method('getSize')->willReturn(0);
        $this->requestMock->method('getHeader')->willReturn(false);

        $this->validator->validate('REGULAR10');
        $this->assertTrue(true);
    }

    public function testMobileCouponWithHeaderPassesValidation(): void
    {
        $this->collectionMock->method('getSize')->willReturn(1);
        $this->requestMock->method('getHeader')
            ->with(MobileCouponValidator::MOBILE_HEADER)
            ->willReturn('1');

        $this->validator->validate('MOBILE20');
        $this->assertTrue(true);
    }

    public function testMobileCouponWithoutHeaderThrowsException(): void
    {
        $this->collectionMock->method('getSize')->willReturn(1);
        $this->requestMock->method('getHeader')
            ->with(MobileCouponValidator::MOBILE_HEADER)
            ->willReturn(false);

        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage('This coupon is available only in the mobile app.');

        $this->validator->validate('MOBILE20');
    }

    public function testIsMobileOnlyCouponReturnsTrue(): void
    {
        $this->collectionMock->method('getSize')->willReturn(1);
        $this->assertTrue($this->validator->isMobileOnlyCoupon('MOBILE20'));
    }

    public function testIsMobileOnlyCouponReturnsFalse(): void
    {
        $this->collectionMock->method('getSize')->willReturn(0);
        $this->assertFalse($this->validator->isMobileOnlyCoupon('REGULAR10'));
    }

    public function testIsMobileRequestWithHeader(): void
    {
        $this->requestMock->method('getHeader')
            ->with(MobileCouponValidator::MOBILE_HEADER)
            ->willReturn('1');

        $this->assertTrue($this->validator->isMobileRequest());
    }

    public function testIsMobileRequestWithoutHeader(): void
    {
        $this->requestMock->method('getHeader')
            ->with(MobileCouponValidator::MOBILE_HEADER)
            ->willReturn(false);

        $this->assertFalse($this->validator->isMobileRequest());
    }
}
