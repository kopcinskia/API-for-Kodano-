<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Test\Unit\Plugin;

use Kodano\MobileCoupon\Model\MobileCouponValidator;
use Kodano\MobileCoupon\Plugin\CouponManagementPlugin;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\CouponManagementInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class CouponManagementPluginTest extends TestCase
{
    private CouponManagementPlugin $plugin;
    private MobileCouponValidator|MockObject $validatorMock;
    private CouponManagementInterface|MockObject $subjectMock;

    protected function setUp(): void
    {
        $this->validatorMock = $this->createMock(MobileCouponValidator::class);
        $this->subjectMock = $this->createMock(CouponManagementInterface::class);

        $this->plugin = new CouponManagementPlugin($this->validatorMock);
    }

    public function testBeforeSetCallsValidator(): void
    {
        $couponCode = 'TEST10';

        $this->validatorMock->expects($this->once())
            ->method('validate')
            ->with($couponCode);

        $result = $this->plugin->beforeSet($this->subjectMock, 1, $couponCode);
        $this->assertNull($result);
    }

    public function testBeforeSetThrowsWhenValidatorThrows(): void
    {
        $couponCode = 'MOBILE20';

        $this->validatorMock->expects($this->once())
            ->method('validate')
            ->with($couponCode)
            ->willThrowException(new LocalizedException(
                __('This coupon is available only in the mobile app.')
            ));

        $this->expectException(LocalizedException::class);
        $this->plugin->beforeSet($this->subjectMock, 1, $couponCode);
    }

    public function testBeforeSetPassesForRegularCoupon(): void
    {
        $couponCode = 'REGULAR10';

        $this->validatorMock->expects($this->once())
            ->method('validate')
            ->with($couponCode);

        $result = $this->plugin->beforeSet($this->subjectMock, 1, $couponCode);
        $this->assertNull($result);
    }
}
