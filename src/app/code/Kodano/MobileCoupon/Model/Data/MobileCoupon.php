<?php

declare(strict_types=1);

namespace Kodano\MobileCoupon\Model\Data;

use Kodano\MobileCoupon\Api\Data\MobileCouponInterface;
use Magento\Framework\DataObject;

/**
 * Data model for mobile coupon REST API response.
 */
class MobileCoupon extends DataObject implements MobileCouponInterface
{
    /**
     * @inheritdoc
     */
    public function getRuleId()
    {
        return (int) $this->getData('rule_id');
    }

    /**
     * @inheritdoc
     */
    public function setRuleId($ruleId)
    {
        return $this->setData('rule_id', $ruleId);
    }

    /**
     * @inheritdoc
     */
    public function getName()
    {
        return (string) $this->getData('name');
    }

    /**
     * @inheritdoc
     */
    public function setName($name)
    {
        return $this->setData('name', $name);
    }

    /**
     * @inheritdoc
     */
    public function getCode()
    {
        return (string) $this->getData('code');
    }

    /**
     * @inheritdoc
     */
    public function setCode($code)
    {
        return $this->setData('code', $code);
    }

    /**
     * @inheritdoc
     */
    public function getOnMobile()
    {
        return (bool) $this->getData('on_mobile');
    }

    /**
     * @inheritdoc
     */
    public function setOnMobile($onMobile)
    {
        return $this->setData('on_mobile', $onMobile);
    }
}
