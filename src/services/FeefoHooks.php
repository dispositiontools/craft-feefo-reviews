<?php

namespace dispositiontools\feeforeviews\services;

use Craft;
use yii\base\Component;
use dispositiontools\feeforeviews\FeefoReviews;
use dispositiontools\feeforeviews\records\FeefoWebhooks as FeefoWebhooksRecord;
use dispositiontools\feeforeviews\models\FeefoWebhooks as FeefoWebhooksModel;


/**
 * Feefo Hooks service
 */
class FeefoHooks extends Component
{

     /**
     * Stores feefo hook  to DB.
     *
     * @return model
     */
    public function saveFeefoHook(FeefoWebhooksModel $model): FeefoWebhooksModel
    {
        // FeefoReviews::$plugin->feefoHooks->saveFeefoHook($model);
        $isNew = !$model->id;
        //ray("Save feefor review to DB: ", $model->attributes);
        
        if (!$isNew) {
            $record = FeefoWebhooksRecord::findOne(['id' => $model->id]);
        } else {
            $record = new FeefoWebhooksRecord();
        }
            

        $fieldsToUpdate = [
            'id', 
            'hookContent', 
            'hookStatus', 
        ];
            
        foreach ($fieldsToUpdate as $handle) {
            if (property_exists($model, $handle)) {
                $record->$handle = $model->$handle;
            }
        }
        
        $record->validate();
        $model->addErrors($record->getErrors());
        

        $record->save(false);

        if ($isNew) {
            $model->id = $record->id;
        }
        
        return  $model;
    }
}
