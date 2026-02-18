<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Api;

/**
 * Management interface for mobile-only coupons.
 *
 * @api
 */
interface MobileCouponManagementInterface
{
    /**
     * Get list of sales rules marked as mobile-only.
     *
     * @return \Kodano\MobileCoupon\Api\Data\MobileCouponInterface[]
     */
    public function getList();

    /**
     * Mark a sales rule as mobile-only.
     *
     * @param int $ruleId
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function markAsMobile($ruleId);

    /**
     * Unmark a sales rule as mobile-only.
     *
     * @param int $ruleId
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function unmarkAsMobile($ruleId);
}
