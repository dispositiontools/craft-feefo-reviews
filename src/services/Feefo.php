<?php

namespace dispositiontools\feeforeviews\services;

use Craft;
use yii\base\Component;
use dispositiontools\feeforeviews\FeefoReviews;
use craft\commerce\elements\Order as OrderElement;
use dispositiontools\feeforeviews\models\FeefoReview as FeefoReviewModel;
use craft\helpers\Queue as QueueHelper;
use dispositiontools\feeforeviews\jobs\SendFeefoReviewRequest as SendFeefoReviewRequestJob;
use DateTime;
/**
 * Feefo service
 */
class Feefo extends Component
{

    //FeefoReviews::$plugin->reviews->syncOrderWithFeefoByOrderId($orderId);
    public function syncOrderWithFeefoByOrderId($orderId)
    {
        $order = OrderElement::find()->siteId('*')->id($orderId)->one();
        if (!$order) {
            return;
        }
        $this->syncOrderWithFeefo($order);
    }


    //FeefoReviews::$plugin->reviews->syncOrderWithFeefo($order);
    public function syncOrderWithFeefo($order)
    {
        if (!$order) {
            return;
        }
        $customer = $order->customer;
        $dateCompleted = $order->dateOrdered;

        $productTypeIds = array_map('intval', FeefoReviews::$plugin->getSettings()->productTypeIds);

        $lineItems = $order->getLineItems();
        //ray($lineItems);
        $purchases = [];
        foreach ($lineItems as $lineItem) {

            //ray("checking: Lineitem ".$lineItem->id);

            $purchaseable = $lineItem->getPurchasable();
            if (!$purchaseable) {
                //ray( "No purchaseable found for line item #{$lineItem->id} in order #{$order->id}... skipping");
                continue;
            }

            $product = $purchaseable->getProduct();
            if (!$product) {
                //ray( "No product found for purchaseable #{$purchaseable->id} in line item #{$lineItem->id} in order #{$order->id}... skipping");
                continue;
            }
            if( ! ( in_array( $product->typeId, $productTypeIds, true )    && $product->getFieldValue("sendFeefoReviewPrompt") == true )  ){
                //ray( "Skipping product #{$product->id} (type: {$product->getType()->handle}) as it's not configured for review");
            
                continue; // skip any products not configured for review
            }

            $lineItemDescription = $product->title;
            $productLink = $product->url;

            $orderDate = $order->dateOrdered;
            $feedbackDate = $this->getReviewDate($orderDate->format("Y-m-d"));
             // hydrate product sales details with order data 
            $productSaleDetails = [
                "name" => $customer->firstName,
                "email" => $customer->email,
                "date" => $orderDate->format("Y-m-d"),
                "feedbackdate" => $feedbackDate->format("Y-m-d"),
                "orderref" => $order->id,
                "customerref" =>  $customer->id,
                "description" => $lineItemDescription,
                "productsearchcode" => $lineItem->sku,
            ];

            if($productLink){
                $productSaleDetails['productlink'] = $productLink;
            }

            $FeefoReviewModel = new FeefoReviewModel();
            $FeefoReviewModel->siteId = $order->siteId;
            $FeefoReviewModel->customerId = $customer->id;
            $FeefoReviewModel->orderId = $order->id;
            $FeefoReviewModel->reviewStatus = "request-pending";
            $FeefoReviewModel->lineItemId = $lineItem->id;
            $FeefoReviewModel->productId = $product->id;
            $FeefoReviewModel->reviewType = "product";
            // if using product reviews or variant reviews
            $FeefoReviewModel->sku = $product->defaultSku;
            $FeefoReviewModel->productTypeId = $product->typeId;
            $FeefoReviewModel->variantId = $purchaseable->id;
            $FeefoReviewModel->reviewRequestJson = json_encode($productSaleDetails);
            //ray($FeefoReviewModel);
            $FeefoReviewModel = FeefoReviews::$plugin->reviews->saveFeefoReview( $FeefoReviewModel) ;
            // then either create a job to request the review to Feefo
            // or do it immediately if the setting says so. 


            if($FeefoReviewModel->id)
            {
                QueueHelper::push( new SendFeefoReviewRequestJob([
                    'feefoReviewId' => $FeefoReviewModel->id,
                ]) );
            }
            

    


        }
        return true;
        
    }

    public function getReviewDate(string $inputDate): DateTime 
    {
        $date = new DateTime($inputDate);
        $now = new DateTime();

        // Clone and modify to get date + 3 weeks
        $threeWeeksLater = clone $date;
        $threeWeeksLater->modify('+3 weeks');

        // Check if the original date is more than 3 weeks ago
        $threeWeeksAgo = (clone $now)->modify('-3 weeks');
        if ($date < $threeWeeksAgo) {
            return $now;
        }

        return $threeWeeksLater;
    }
}
