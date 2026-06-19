<?php

namespace dispositiontools\feeforeviews\jobs;

use Craft;
use craft\queue\BaseJob;
use dispositiontools\feeforeviews\FeefoReviews;
/**
 * Parse Order For Feefo Reviews queue job
 */
class ParseOrderForFeefoReviews extends BaseJob
{

    public ?int $orderId = null;
    function execute($queue): void
    {
        // ...
        FeefoReviews::$plugin->feefo->syncOrderWithFeefoByOrderId($this->orderId);
    }

    protected function defaultDescription(): ?string
    {
        return "Queue order #{$this->orderId} for syncing with Feefo Reviews module";
    }
}
