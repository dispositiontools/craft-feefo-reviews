<?php

namespace dispositiontools\feeforeviews\controllers;

use Craft;
use craft\web\Controller;
use yii\web\Response;
use dispositiontools\feeforeviews\models\FeefoWebhooks as FeefoWebhooksModel;
use dispositiontools\feeforeviews\FeefoReviews;
/**
 * Feefo Webhooks controller
 */
class FeefoWebhooksController extends Controller
{
    public $defaultAction = 'index';
     
    protected array|bool|int $allowAnonymous = true;

    /**
     * feefo-reviews/feefo-webhooks action
     */
    public function actionIndex(): Response
    {
        // ...
    }

    public function beforeAction($action): bool
    {
        // Don’t require a CSRF token for incoming webhooks:
        if ($action->id === 'reviews') {
            $this->enableCsrfValidation = false;
        }

        return parent::beforeAction($action);
    }

    /**
     * feefo-reviews/feefo-webhooks/reviews action
     */
    public function actionReviews(): Response
    {
        // ...
        $this->requirePostRequest();
        $payload = Craft::$app->getRequest()->getRawBody();

        $FeefoWebhooksModel = new FeefoWebhooksModel();
        $FeefoWebhooksModel->hookContent = $payload;
        $FeefoWebhooksModel->hookStatus = "received";
        FeefoReviews::$plugin->feefoHooks->saveFeefoHook($FeefoWebhooksModel);
        
        return $this->asJson(['success' => true]);
        return $this->asErrorJson("Failed to save webhook");
    }
}
