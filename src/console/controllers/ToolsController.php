<?php

namespace dispositiontools\feeforeviews\console\controllers;

use Craft;
use craft\console\Controller;
use yii\console\ExitCode;
use dispositiontools\feeforeviews\FeefoReviews;
/**
 * Tools controller
 */
class ToolsController extends Controller
{
    public $defaultAction = 'index';

    public function options($actionID): array
    {
        $options = parent::options($actionID);
        switch ($actionID) {
            case 'index':
                // $options[] = '...';
                break;
        }
        return $options;
    }

    /**
     * feefo-reviews/tools command
     */
    public function actionIndex(): int
    {
        // ...
        return ExitCode::OK;
    }

    /**
     * feefo-reviews/tools/get-feefo-access-token command
     */
    public function actionGetFeefoAccessToken(): int
    {
        // ...
        $feefoAccessToken = FeefoReviews::$plugin->feefoApiCalls->getFeefoAccessToken();
        echo "Token:" .$feefoAccessToken;
        return ExitCode::OK;
    }


    //551388

    /**
     * feefo-reviews/tools/sync-order-with-feefo-by-order-id 551388
     */
    public function actionSyncOrderWithFeefoByOrderId($orderId): int
    {
        // ...
        FeefoReviews::$plugin->feefo->syncOrderWithFeefoByOrderId($orderId);
        return ExitCode::OK;
    }


    /**
     * feefo-reviews/tools/send-review-request-to-feefo 2
     */
    public function actionSendReviewRequestToFeefo($feefoReviewModelId): int
    {
        // ...
        FeefoReviews::$plugin->reviews->sendFeeforReviewRequestToFeefo( $feefoReviewModelId );
        return ExitCode::OK;
    }


    // feefo-reviews/tools/queue-past-orders 2025-06-15 2025-07-12
    public function actionQueuePastOrders($orderStartDate = null,  $orderEndDate = null, $siteId = '*'): int
    {
        // ...
        FeefoReviews::$plugin->reviews->queuePastOrders($orderStartDate, $orderEndDate,  $siteId);
                    
        return ExitCode::OK;
    }

    // feefo-reviews/tools/queue-past-orders-with-product-ids 2026-01-15 2026-02-12 2330809,2330770,2304085,2330791,2262005

    // troubling jesus products: 2330809,2330770,2304085,2330791,2262005
    public function actionQueuePastOrdersWithProductIds($orderStartDate = null,  $orderEndDate = null, $productIds, $siteId = '*'): int
    {
        // ...
        if(str_contains( $productIds,  ","))
        {
            $productIdsArray = explode(",", $productIds);
        }else{
            $productIdsArray[]=$productIds;
        }
        
        print_r($productIdsArray);
        FeefoReviews::$plugin->reviews->queuePastOrdersWithProductsByProductId($orderStartDate, $orderEndDate, $productIdsArray, $siteId);
                    
        return ExitCode::OK;
    }


    // feefo-reviews/tools/get-feefo-reviews command
    public function actionGetFeefoReviews(): int
    {
        // ...
        FeefoReviews::$plugin->feefoApiCalls->getFeefoReviews();
                    
        return ExitCode::OK;
    }


    // feefo-reviews/tools/update-review-requests-with-sku command
    public function actionUpdateReviewRequestsWithSku(): int
    {
        // ...
        FeefoReviews::$plugin->reviews->updateReviewRequestsWithSku();
                    
        return ExitCode::OK;
    }
    


    

    


    
}
