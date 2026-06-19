<?php

namespace dispositiontools\feeforeviews\models;

use Craft;
use craft\base\Model;
use DateTime;
/**
 * Feefo Review model
 */
class FeefoReview extends Model
{
    public ?int $id = null;
    public ?int $siteId = null;
    public ?int $customerId = null;
    public ?int $orderId = null;
    public ?int $lineItemId = null;
    public ?int $feefoSettingsId = null;
    public ?int $productId = null;
    public ?string $sku = null;
    public ?int $productTypeId = null;
    public ?int $variantId = null;
    public ?DateTime $feedbackRequestSentDate = null;
    public ?DateTime $feedbackGivenDate = null;
    public ?bool $reviewed = null;
    public ?float $reviewValue = null;
    public ?int $feefoId = null;
    public ?string $review = null;
    public ?string $reviewStatus = null;
    public ?string $reviewType = null;

    public ?DateTime $dateReviewApiRequested = null;
    public ?string $reviewApiResultJson = null;
    public ?string $reviewRequestJson = null;
    
    public ?DateTime $dateCreated = null;
    public ?DateTime $dateUpdated = null;
    public ?string $uid = null;



    protected function defineRules(): array
    {
        return array_merge(parent::defineRules(), [
            // ...
        ]);
    }
}
