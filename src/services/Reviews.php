<?php

namespace dispositiontools\feeforeviews\services;

use Craft;
use yii\base\Component;
use dispositiontools\feeforeviews\FeefoReviews;
use dispositiontools\feeforeviews\records\FeefoReview as FeefoReviewRecord;
use dispositiontools\feeforeviews\models\FeefoReview as FeefoReviewModel;
use craft\helpers\Queue as QueueHelper;
use dispositiontools\feeforeviews\jobs\ParseOrderForFeefoReviews as ParseOrderForFeefoReviewsJob;
use craft\commerce\elements\Order as OrderElement;
use craft\commerce\elements\Product as ProductElement;
use DateTime;
/**
 * Feefo Reviews service
 */
class Reviews extends Component
{

    /**
     * Stores feefo review  to DB.
     *
     * @return model
     */
    public function saveFeefoReview(FeefoReviewModel $model): FeefoReviewModel
    {
        // FeefoReviews::$plugin->reviews->saveFeefoReview($productSaleDetails);
        $isNew = !$model->id;
        //ray("Save feefor review to DB: ", $model->attributes);
        
        if (!$isNew) {
            $record = FeefoReviewRecord::findOne(['id' => $model->id]);
        } else {
            $record = new FeefoReviewRecord();
        }
            

            $fieldsToUpdate = [
                'siteId', 
                'customerId', 
                'orderId', 
                'lineItemId', 
                'productId', 
                'productTypeId', 
                'variantId', 
                'feedbackRequestSentDate', 
                'feedbackGivenDate', 
                'reviewed', 
                'reviewStatus',
                'reviewType',
                'reviewRequestJson',
                'reviewValue', 
                'feefoId', 
                'review', 
                'sku', 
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

    /**
     * get feefo review from DB.
     *
     * @return model
     */
    public function getFeefoReviewById($feefoReviewId): ?FeefoReviewModel
    {
        // FeefoReviews::$plugin->reviews->getFeefoReviewById($feefoReviewId);

        $record = FeefoReviewRecord::findOne(['id' => $feefoReviewId]);
        if ($record) {
            $model = new FeefoReviewModel();
            $model->setAttributes($record->getAttributes(), false);
            return $model;
        }
        return null;


    }


    public function sendFeeforReviewRequestToFeefo($feefoReviewId): bool
    {
        // FeefoReviews::$plugin->reviews->sendFeeforReviewRequestToFeefo($feefoReviewId);

        $model = $this->getFeefoReviewById($feefoReviewId);
        if ($model && $model->reviewRequestJson) {
            // Send request to feefo
            //...
  
            $productSaleDetails = json_decode($model->reviewRequestJson, true);
            $results = FeefoReviews::$plugin->feefoApiCalls->enterSaleRemotely($productSaleDetails);
            // update model status to requested
            // update 
            $model->reviewStatus = "review-requested";
            $now = new DateTime();
            $model->feedbackRequestSentDate = $now;
            $model = $this->saveFeefoReview($model);
            return true;
        }
        return false;
    }


   
    public function queuePastOrders($orderStartDate, $orderEndDate, $siteId = '*'){
        // FeefoReviews::$plugin->reviews->queuePastOrders($orderStartDate, $orderEndDate,  '*');
        // get old orders

        if( ! $orderStartDate || ! $orderEndDate){
            return "Needs a startOrderId and endOrderId";
        }
        $orders = OrderElement::find()->siteId($siteId)->dateOrdered(['and', '>=' . $orderStartDate, '<='.$orderEndDate])->isCompleted(1)->orderBy("dateOrdered ASC")->all();
        foreach ($orders as $order) {
            
            QueueHelper::push( new ParseOrderForFeefoReviewsJob([
                'orderId' => $order->id,
            ]) );
            /* */
            echo "Queued order #{$order->id} for parsing for Feefo reviews - {$order->dateOrdered->format('Y-m-d')}\n";
        }
    }

    public function queuePastOrdersWithProductsByProductId($orderStartDate, $orderEndDate, array $productIds, $siteId = '*'){
        // FeefoReviews::$plugin->reviews->queuePastOrders($orderStartDate, $orderEndDate,  '*');
        // get old orders

        if( ! $orderStartDate || ! $orderEndDate){
            return "Needs a startOrderId and endOrderId";
        }
        if (empty($productIds)) {
            return "Needs productIds";
        }

        $products = ProductElement::find()->id($productIds)->siteId($siteId)->all();
        $purchasableIds = [];
        foreach ($products as $product) {
            foreach ($product->getVariants() as $variant) {
                $purchasableIds[] = $variant->id;
            }
        }
        $purchasableIds = array_values(array_unique($purchasableIds));
        if (empty($purchasableIds)) {
            return "No purchasables found for provided productIds";
        }

        $orders = OrderElement::find()
            ->siteId($siteId)
            ->dateOrdered(['and', '>=' . $orderStartDate, '<=' . $orderEndDate])
            ->isCompleted(1)
            ->hasPurchasables($purchasableIds)
            ->orderBy("dateOrdered ASC")
            ->all();
        foreach ($orders as $order) {
            
            QueueHelper::push( new ParseOrderForFeefoReviewsJob([
                'orderId' => $order->id,
            ]) );
            /* */
            echo "Queued order #{$order->id} for parsing for Feefo reviews - {$order->dateOrdered->format('Y-m-d')}\n";
        }
    }

    public function updateReviewRequestsWithSku(){
        // FeefoReviews::$plugin->reviews->queuePastOrders($orderStartDate, $orderEndDate,  '*');
        // get old orders

        $reviewRequests = FeefoReviewRecord::find()->where(['sku' => null])->all();

        foreach ($reviewRequests as $reviewRequest) {

            $product = ProductElement::find()->id($reviewRequest->productId)->one();
            if ($product) {
                $model = $this->getFeefoReviewById($reviewRequest->id);
                $model->sku = $product->defaultSku;
                $model = $this->saveFeefoReview($model);
            }
        }
    }





    

}
