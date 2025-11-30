<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%author_subscriber}}`.
 */
class m251130_113633_create_author_subscriber_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%author_subscriber}}', [
            'author_id' => $this->integer()->notNull(),
            'subscriber_id' => $this->integer()->notNull(),
            'PRIMARY KEY(author_id, subscriber_id)',
        ]);

        $this->createIndex(
            'idx-author_subscriber-author_id',
            '{{%author_subscriber}}',
            'author_id'
        );
        $this->createIndex(
            'idx-author_subscriber-subscriber_id',
            '{{%author_subscriber}}',
            'subscriber_id'
        );

        $this->addForeignKey(
            'fk-author_subscriber-author_id',
            '{{%author_subscriber}}',
            'author_id',
            '{{%author}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-author_subscriber-subscriber_id',
            '{{%author_subscriber}}',
            'subscriber_id',
            '{{%subscriber}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-author_subscriber-author_id', '{{%author_subscriber}}');
        $this->dropForeignKey('fk-author_subscriber-subscriber_id', '{{%author_subscriber}}');
        $this->dropTable('{{%author_subscriber}}');
    }
}
