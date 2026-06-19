<?php

namespace dispositiontools\feeforeviews;

use Craft;
use craft\base\Model;
use craft\base\Plugin;
use craft\commerce\Plugin as CommercePlugin;
use craft\commerce\elements\Order;
use craft\helpers\Queue as QueueHelper;
use dispositiontools\feeforeviews\jobs\ParseOrderForFeefoReviews as ParseOrderForFeefoReviewsJob;
use dispositiontools\feeforeviews\models\Settings;
use dispositiontools\feeforeviews\services\Feefo;
use dispositiontools\feeforeviews\services\FeefoApiCalls;
use dispositiontools\feeforeviews\services\FeefoHooks;
use dispositiontools\feeforeviews\services\Reviews;
use yii\base\Event;

/**
 * Feefo Reviews plugin
 *
 * @method static FeefoReviews getInstance()
 * @method Settings getSettings()
 * @author Disposition Tools <support@disposition.tools>
 * @copyright Disposition Tools
 * @license https://craftcms.github.io/license/ Craft License
 * @property-read FeefoApiCalls $feefoApiCalls
 * @property-read Feefo $feefo
 * @property-read Reviews $reviews
 * @property-read FeefoHooks $feefoHooks
 */
class FeefoReviews extends Plugin
{
    public string $schemaVersion = '1.0.0';
    public bool $hasCpSettings = true;
    public static $plugin;

    public static function config(): array
    {
        return [
            'components' => ['feefoApiCalls' => FeefoApiCalls::class, 'feefo' => Feefo::class, 'reviews' => Reviews::class, 'feefoHooks' => FeefoHooks::class],
        ];
    }

    public function init(): void
    {
        parent::init();
        self::$plugin = $this;
        $this->attachEventHandlers();

        // todo: check if craft commerce is installed

        // Any code that creates an element query or loads Twig should be deferred until
        // after Craft is fully initialized, to avoid conflicts with other plugins/modules
        Craft::$app->onInit(function() {
            // ...
        });
    }

    protected function createSettingsModel(): ?Model
    {
        return Craft::createObject(Settings::class);
    }

    protected function settingsHtml(): ?string
    {
        $productTypeOptions = array_map(static function($productType): array {
            return [
                'label' => $productType->name,
                'value' => $productType->id,
            ];
        }, CommercePlugin::getInstance()->getProductTypes()->getAllProductTypes());

        return Craft::$app->view->renderTemplate('feefo-reviews/_settings.twig', [
            'plugin' => $this,
            'settings' => $this->getSettings(),
            'productTypeOptions' => $productTypeOptions,
        ]);
    }

    private function attachEventHandlers(): void
    {
        // Register event handlers here ...
        // (see https://craftcms.com/docs/4.x/extend/events.html to get started)

         Event::on(Order::class, Order::EVENT_AFTER_COMPLETE_ORDER, function(Event $e) {
            $order = $e->sender;
            QueueHelper::push( new ParseOrderForFeefoReviewsJob([
                'orderId' => $order->id,
            ]) );
         });


    }
}
