<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Model;

use Kodano\MobileCoupon\Api\Data\MobileCouponInterface;
use Kodano\MobileCoupon\Api\Data\MobileCouponInterfaceFactory;
use Kodano\MobileCoupon\Api\MobileCouponManagementInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Api\RuleRepositoryInterface;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as RuleCollectionFactory;

/**
 * REST API implementation for managing mobile-only coupons.
 */
class MobileCouponManagement implements MobileCouponManagementInterface
{
    private RuleRepositoryInterface $ruleRepository;
    private RuleCollectionFactory $ruleCollectionFactory;
    private MobileCouponInterfaceFactory $mobileCouponFactory;

    public function __construct(
        RuleRepositoryInterface $ruleRepository,
        RuleCollectionFactory $ruleCollectionFactory,
        MobileCouponInterfaceFactory $mobileCouponFactory
    ) {
        $this->ruleRepository = $ruleRepository;
        $this->ruleCollectionFactory = $ruleCollectionFactory;
        $this->mobileCouponFactory = $mobileCouponFactory;
    }

    /**
     * @inheritdoc
     */
    public function getList()
    {
        $collection = $this->ruleCollectionFactory->create();
        $collection->getSelect()
            ->joinLeft(
                ['sc' => $collection->getTable('salesrule_coupon')],
                'main_table.rule_id = sc.rule_id AND sc.is_primary = 1',
                ['code']
            )
            ->where('main_table.on_mobile = ?', 1);

        $result = [];
        foreach ($collection as $rule) {
            /** @var MobileCouponInterface $item */
            $item = $this->mobileCouponFactory->create();
            $item->setRuleId((int) $rule->getId())
                ->setName((string) $rule->getName())
                ->setCode($rule->getData('code'))
                ->setOnMobile(true);
            $result[] = $item;
        }

        return $result;
    }

    /**
     * @inheritdoc
     */
    public function markAsMobile($ruleId)
    {
        $rule = $this->ruleRepository->getById($ruleId);
        $rule->setData('on_mobile', 1);
        $this->ruleRepository->save($rule);

        return true;
    }

    /**
     * @inheritdoc
     */
    public function unmarkAsMobile($ruleId)
    {
        $rule = $this->ruleRepository->getById($ruleId);
        $rule->setData('on_mobile', 0);
        $this->ruleRepository->save($rule);

        return true;
    }
}
