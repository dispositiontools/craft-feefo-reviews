<?php

namespace dispositiontools\feeforeviews\migrations;

use Craft;
use craft\db\Migration;

/**
 * Install migration.
 */
class Install extends Migration
{
    /**
     * @inheritdoc
     */
    public function safeUp(): bool
    {
        // Place installation code here...
        $this->createTables();
        $this->db->getSchema()->refresh();
        return true;
    }

    /**
     * @inheritdoc
     */
    public function safeDown(): bool
    {
        // Place uninstallation code here...
        $this->deleteTables();
        return true;
    }



       /**
     * Creates the tables.
     */
    public function createTables(): void
    {
        
        if (!$this->db->tableExists('{{%feeforeviews_reviews}}')) {
            $this->createTable('{{%feeforeviews_reviews}}', [
                'id' => $this->primaryKey(),
                'siteId' => $this->integer()->defaultValue(NULL),
                'customerId' => $this->integer()->defaultValue(NULL),
                'orderId' => $this->integer()->defaultValue(NULL),
                'feefoSettingsId' => $this->integer()->defaultValue(NULL),
                'lineItemId' => $this->integer()->defaultValue(NULL),
                'productId' => $this->integer()->defaultValue(NULL),
                'productTypeId' => $this->integer()->defaultValue(NULL),
                'variantId' => $this->integer()->defaultValue(NULL),
                'feedbackRequestSentDate' => $this->dateTime()->null(),
                'feedbackGivenDate' => $this->dateTime()->null(),
                'reviewed' => $this->boolean()->null(),
                'reviewValue' => $this->decimal(3,2)->null(),
                'feefoId' => $this->integer()->defaultValue(NULL),
                'reviewStatus' => $this->string(64)->null(),
                'reviewType' => $this->string(32)->null(),
                'sku' => $this->string(128)->defaultValue(NULL),
                'review' => $this->text()->null(),
                'reviewApiResultJson' => $this->text()->null(),
                'dateReviewApiRequested' => $this->dateTime()->defaultValue(NULL),
                'reviewRequestJson' => $this->text()->null(),
                'dateCreated' => $this->dateTime()->notNull(),
                'dateUpdated' => $this->dateTime()->notNull(),
                'uid' => $this->uid(),
            ]);
        }


        if (!$this->db->tableExists('{{%feeforeviews_reviews}}')) {
            $this->createTable('{{%feeforeviews_reviews}}', [
                'id' => $this->primaryKey(),
                'hookContent' => $this->text()->defaultValue(NULL),
                'hookStatus' => $this->string(24)->defaultValue(NULL),
                'dateUpdated' => $this->dateTime()->notNull(),
                'dateCreated' => $this->dateTime()->notNull(),
                'uid' => $this->uid(),
            ]);
        }


       

    }

     /**
     * Deletes tables.
     */
    protected function deleteTables(): void
    {
        
        $this->dropTableIfExists('{{%feeforeviews_reviews}}');

    }
}
