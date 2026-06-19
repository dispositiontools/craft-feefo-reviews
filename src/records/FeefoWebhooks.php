<?php

namespace dispositiontools\feeforeviews\records;

use Craft;
use craft\db\ActiveRecord;

/**
 * Feefo Webhooks record
 */
class FeefoWebhooks extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%feeforeviews_webhooks}}';
    }
}
