<?php

namespace dispositiontools\feeforeviews\jobs;

use Craft;
use craft\queue\BaseJob;
use dispositiontools\feeforeviews\FeefoReviews;
/**
 * Send Feefo Review Request queue job
 */
class SendFeefoReviewRequest extends BaseJob
{

    public ?int $feefoReviewId = null;
    function execute($queue): void
    {
        // ...
        FeefoReviews::$plugin->reviews->sendFeeforReviewRequestToFeefo($this->feefoReviewId);
    }

    protected function defaultDescription(): ?string
    {
        return "Queue Feefo review request for review #{$this->feefoReviewId} to Feefo";
    }
}
