<?php

namespace dispositiontools\feeforeviews\models;

use Craft;
use craft\base\Model;
use DateTime;



/**
 * Feefo Webhooks model
 */
class FeefoWebhooks extends Model
{
    public ?int $id = null;
    public ?string $hookContent = null;
    public ?string $hookStatus = null;
    public ?DateTime $dateUpdated = null;
    public ?DateTime $dateCreated = null;
    public ?string $uid = null;


    protected function defineRules(): array
    {
        return array_merge(parent::defineRules(), [
            // ...
        ]);
    }
}
