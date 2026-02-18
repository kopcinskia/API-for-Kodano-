<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Api\Data;

/**
 * Mobile coupon data interface for REST API response.
 *
 * @api
 */
interface MobileCouponInterface
{
    /**
     * Get sales rule ID.
     *
     * @return int
     */
    public function getRuleId();

    /**
     * Set sales rule ID.
     *
     * @param int $ruleId
     * @return \Kodano\MobileCoupon\Api\Data\MobileCouponInterface
     */
    public function setRuleId($ruleId);

    /**
     * Get rule name.
     *
     * @return string
     */
    public function getName();

    /**
     * Set rule name.
     *
     * @param string $name
     * @return \Kodano\MobileCoupon\Api\Data\MobileCouponInterface
     */
    public function setName($name);

    /**
     * Get coupon code.
     *
     * @return string
     */
    public function getCode();

    /**
     * Set coupon code.
     *
     * @param string $code
     * @return \Kodano\MobileCoupon\Api\Data\MobileCouponInterface
     */
    public function setCode($code);

    /**
     * Get on_mobile flag.
     *
     * @return bool
     * @SuppressWarnings(PHPMD.BooleanGetMethodName)
     */
    public function getOnMobile();

    /**
     * Set on_mobile flag.
     *
     * @param bool $onMobile
     * @return \Kodano\MobileCoupon\Api\Data\MobileCouponInterface
     */
    public function setOnMobile($onMobile);
}
