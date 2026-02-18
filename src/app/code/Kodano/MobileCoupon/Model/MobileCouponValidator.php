<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Model;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as RuleCollectionFactory;

/**
 * Validates whether a coupon code can be applied based on its on_mobile flag
 * and the presence of the X-Kodano-Mobile request header.
 */
class MobileCouponValidator
{
    public const MOBILE_HEADER = 'X-Kodano-Mobile';

    private RequestInterface $request;
    private RuleCollectionFactory $ruleCollectionFactory;

    public function __construct(
        RequestInterface $request,
        RuleCollectionFactory $ruleCollectionFactory
    ) {
        $this->request = $request;
        $this->ruleCollectionFactory = $ruleCollectionFactory;
    }

    /**
     * Check if a coupon belongs to a mobile-only rule.
     *
     * @param string $couponCode
     * @return bool
     */
    public function isMobileOnlyCoupon(string $couponCode): bool
    {
        $collection = $this->ruleCollectionFactory->create();
        $collection->getSelect()
            ->join(
                ['sc' => $collection->getTable('salesrule_coupon')],
                'main_table.rule_id = sc.rule_id',
                []
            )
            ->where('sc.code = ?', $couponCode)
            ->where('main_table.on_mobile = ?', 1);

        return $collection->getSize() > 0;
    }

    /**
     * Check if current request comes from mobile app.
     *
     * @return bool
     */
    public function isMobileRequest(): bool
    {
        return (bool) $this->request->getHeader(self::MOBILE_HEADER);
    }

    /**
     * Validate coupon application. Throws exception if mobile-only coupon
     * is applied without mobile header.
     *
     * @param string $couponCode
     * @return void
     * @throws LocalizedException
     */
    public function validate(string $couponCode): void
    {
        if ($this->isMobileOnlyCoupon($couponCode) && !$this->isMobileRequest()) {
            throw new LocalizedException(
                __('This coupon is available only in the mobile app.')
            );
        }
    }
}
