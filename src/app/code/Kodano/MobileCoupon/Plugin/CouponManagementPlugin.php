<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Plugin;

use Kodano\MobileCoupon\Model\MobileCouponValidator;
use Magento\Framework\Exception\LocalizedException;
use Magento\Quote\Api\CouponManagementInterface;

/**
 * Plugin on CouponManagementInterface::set().
 *
 * Intercepts coupon application via REST API and frontend AJAX.
 * Blocks mobile-only coupons when the X-Kodano-Mobile header is absent.
 *
 * This does NOT affect collectTotals() — a mobile coupon already saved
 * on the quote will continue to work during cart refresh on frontend.
 */
class CouponManagementPlugin
{
    private MobileCouponValidator $validator;

    public function __construct(MobileCouponValidator $validator)
    {
        $this->validator = $validator;
    }

    /**
     * Before setting coupon code, validate mobile-only restriction.
     *
     * @param CouponManagementInterface $subject
     * @param int $cartId
     * @param string $couponCode
     * @return null
     * @throws LocalizedException
     */
    public function beforeSet(
        CouponManagementInterface $subject,
        $cartId,
        $couponCode
    ) {
        $this->validator->validate($couponCode);
        return null;
    }
}
