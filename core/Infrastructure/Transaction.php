<?php

namespace Core\Infrastructure;

use Throwable;
use Yii;

class Transaction
{
    public static function run(callable $callback, int $isolationLevel = null)
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction($isolationLevel);

        try {
            $result = $callback($transaction);
            $transaction->commit();
            return $result;
        } catch (Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }
}
