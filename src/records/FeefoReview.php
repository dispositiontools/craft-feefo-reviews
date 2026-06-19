<?php

namespace dispositiontools\feeforeviews\records;

use Craft;
use craft\db\ActiveRecord;

/**
 * Feefo Review record
 */
class FeefoReview extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%feeforeviews_reviews}}';
    }
}
