<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Test\Unit\Plugin\GraphQl;

use Kodano\MobileCoupon\Model\MobileCouponValidator;
use Kodano\MobileCoupon\Plugin\GraphQl\SetCouponCodeOnCartPlugin;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Quote\Model\Quote;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class SetCouponCodeOnCartPluginTest extends TestCase
{
    private SetCouponCodeOnCartPlugin $plugin;
    private MobileCouponValidator|MockObject $validatorMock;
    private object $subjectMock;
    private Quote|MockObject $quoteMock;

    protected function setUp(): void
    {
        $this->validatorMock = $this->createMock(MobileCouponValidator::class);
        $this->subjectMock = new \stdClass();
        $this->quoteMock = $this->createMock(Quote::class);

        $this->plugin = new SetCouponCodeOnCartPlugin($this->validatorMock);
    }

    public function testBeforeExecutePassesForRegularCoupon(): void
    {
        $this->validatorMock->expects($this->once())
            ->method('validate')
            ->with('REGULAR10');

        $result = $this->plugin->beforeExecute($this->subjectMock, $this->quoteMock, 'REGULAR10');
        $this->assertNull($result);
    }

    public function testBeforeExecutePassesForMobileCouponWithHeader(): void
    {
        $this->validatorMock->expects($this->once())
            ->method('validate')
            ->with('MOBILE20');

        $result = $this->plugin->beforeExecute($this->subjectMock, $this->quoteMock, 'MOBILE20');
        $this->assertNull($result);
    }

    public function testBeforeExecuteThrowsGraphQlExceptionForMobileCouponWithoutHeader(): void
    {
        $this->validatorMock->expects($this->once())
            ->method('validate')
            ->with('MOBILE20')
            ->willThrowException(new LocalizedException(
                __('This coupon is available only in the mobile app.')
            ));

        $this->expectException(GraphQlInputException::class);
        $this->plugin->beforeExecute($this->subjectMock, $this->quoteMock, 'MOBILE20');
    }
}
