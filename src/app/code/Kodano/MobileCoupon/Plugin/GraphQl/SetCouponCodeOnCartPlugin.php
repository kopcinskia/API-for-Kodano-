<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Plugin\GraphQl;

use Kodano\MobileCoupon\Model\MobileCouponValidator;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Quote\Model\Quote;
use Magento\QuoteGraphQl\Model\Cart\SetCouponCodeOnCart;

/**
 * Plugin on SetCouponCodeOnCart::execute().
 *
 * Intercepts coupon application via GraphQL mutation applyCouponToCart.
 * Blocks mobile-only coupons when the X-Kodano-Mobile header is absent.
 * Mobile apps must send the header to apply mobile-only coupons.
 */
class SetCouponCodeOnCartPlugin
{
    private MobileCouponValidator $validator;

    public function __construct(MobileCouponValidator $validator)
    {
        $this->validator = $validator;
    }

    /**
     * Before applying coupon via GraphQL, validate mobile-only restriction.
     *
     * @param SetCouponCodeOnCart $subject
     * @param Quote $cart
     * @param string $couponCode
     * @return null
     * @throws GraphQlInputException
     */
    public function beforeExecute(
        $subject,
        Quote $cart,
        string $couponCode
    ) {
        try {
            $this->validator->validate($couponCode);
        } catch (LocalizedException $e) {
            throw new GraphQlInputException(__($e->getMessage()));
        }
        return null;
    }
}
