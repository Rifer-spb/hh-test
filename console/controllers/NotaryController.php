<?php

namespace console\controllers;

use Core\Model\User\Notary\NotaryProfilePhone;
use yii\console\Controller;
use Console\UseCase\Notary\ClearUseCase;
use Console\UseCase\Notary\DoubleUseCase;
use Console\UseCase\Notary\UpdateYearCountUseCase;
use Console\UseCase\Notary\ScanUseCase;
use yii\db\Expression;

class NotaryController extends Controller
{
    public function __construct(
        $id,
        $module,
        private ScanUseCase $scanUseCase,
        private UpdateYearCountUseCase $updateYearCountUseCase,
        private DoubleUseCase $doubleUseCase,
        private ClearUseCase $clearUseCase,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionScan(): void
    {
        try {
            $this->scanUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    /*
    public function actionClear(): void
    {
        try {
            $this->clearUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionDouble(): void
    {
        try {
            $this->doubleUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }
    */

    public function actionUpdateYearCount(): void
    {
        try {
            $this->updateYearCountUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    /*
    // Нормализация телефона (только цифры, начинается с 7)
    private function normalizePhone($phone)
    {
        // Оставляем только цифры
        $normalized = preg_replace('/[^0-9]/', '', $phone);

        // Если номер начинается с 8, меняем на 7
        if (strlen($normalized) === 11 && $normalized[0] === '8') {
            $normalized = '7' . substr($normalized, 1);
        }
        // Если номер из 10 цифр, добавляем 7 в начало
        elseif (strlen($normalized) === 10) {
            $normalized = '7' . $normalized;
        }
        // Если номер из 11 цифр и начинается с 7, оставляем как есть
        elseif (strlen($normalized) === 11 && $normalized[0] === '7') {
            // уже нормализован
        }
        // Если номер из 11 цифр и начинается с другой цифры (не 7 и не 8)
        elseif (strlen($normalized) === 11 && $normalized[0] !== '7') {
            // заменяем первую цифру на 7
            $normalized = '7' . substr($normalized, 1);
        }
        // Если номер другой длины, просто оставляем как есть (но с 7 в начале?)
        else {
            // Убираем все кроме цифр, если нет 7 в начале - добавляем
            if (strlen($normalized) > 0 && $normalized[0] !== '7') {
                $normalized = '7' . $normalized;
            }
        }

        return $normalized;
    }

    // Предварительный просмотр (без изменений)
    public function actionPreview()
    {
        echo "=== ПРЕДПРОСМОТР ОЧИСТКИ ТЕЛЕФОНОВ ===\n\n";

        // Получаем все телефоны
        $phones = NotaryProfilePhone::find()
            ->select(['id', 'notaryId', 'phone'])
            ->orderBy(['id' => SORT_ASC])
            ->asArray()
            ->all();

        // Группируем по нормализованному номеру и notaryId
        $groups = [];
        foreach ($phones as $phone) {
            $normalized = $this->normalizePhone($phone['phone']);
            $key = $normalized . '_' . $phone['notaryId'];
            $groups[$key][] = $phone;
        }

        $groupsWithDuplicates = array_filter($groups, function($group) {
            return count($group) > 1;
        });

        if (empty($groupsWithDuplicates)) {
            echo "✅ Дубликатов не найдено.\n";
            return;
        }

        echo "📊 Найдено групп с дубликатами: " . count($groupsWithDuplicates) . "\n\n";

        $totalToDelete = 0;

        foreach ($groupsWithDuplicates as $group) {
            // Сортируем по id (первый - самый старый)
            usort($group, function($a, $b) {
                return $a['id'] - $b['id'];
            });

            $first = $group[0];
            $duplicates = array_slice($group, 1);
            $totalToDelete += count($duplicates);

            $normalizedPhone = $this->normalizePhone($first['phone']);

            echo "📱 notaryId: {$first['notaryId']}\n";
            echo "   Нормализованный номер: {$normalizedPhone}\n";
            echo "   ОСТАВЛЯЕМ (первая запись):\n";
            echo "     - ID: {$first['id']}, текущий телефон: {$first['phone']}\n";
            echo "     - Будет заменен на: {$normalizedPhone}\n";
            echo "   УДАЛЯЕМ (дубликаты):\n";
            foreach ($duplicates as $dup) {
                echo "     - ID: {$dup['id']}, телефон: {$dup['phone']}\n";
            }
            echo "   -------------------------\n";
        }

        echo "\n📊 Итого к удалению: {$totalToDelete} записей\n";
        echo "\n⚠️  Для выполнения очистки запустите: php yii phone-clean/clean\n";
    }

    // Очистка и нормализация
    public function actionClean()
    {
        echo "=== ОЧИСТКА И НОРМАЛИЗАЦИЯ ТЕЛЕФОНОВ ===\n\n";

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            // Получаем все телефоны
            $phones = NotaryProfilePhone::find()
                ->select(['id', 'notaryId', 'phone'])
                ->orderBy(['id' => SORT_ASC])
                ->all();

            // Группируем по нормализованному номеру и notaryId
            $groups = [];
            foreach ($phones as $phone) {
                $normalized = $this->normalizePhone($phone->phone);
                $key = $normalized . '_' . $phone->notaryId;
                $groups[$key][] = $phone;
            }

            $groupsWithDuplicates = array_filter($groups, function($group) {
                return count($group) > 1;
            });

            if (empty($groupsWithDuplicates)) {
                echo "✅ Дубликатов не найдено.\n";
                $transaction->commit();
                return;
            }

            $totalDeleted = 0;
            $totalUpdated = 0;

            foreach ($groupsWithDuplicates as $group) {
                // Сортируем по id (первый - самый старый)
                usort($group, function($a, $b) {
                    return $a->id - $b->id;
                });

                $first = $group[0];
                $duplicates = array_slice($group, 1);

                // Нормализуем телефон первой записи
                $normalizedPhone = $this->normalizePhone($first->phone);

                if ($first->phone !== $normalizedPhone) {
                    $first->phone = $normalizedPhone;
                    $first->saveOrFail();
                    $totalUpdated++;
                    echo "  ✏️  Обновлен ID: {$first->id} -> {$normalizedPhone}\n";
                }

                // Удаляем дубликаты
                foreach ($duplicates as $dup) {
                    $dup->deleteOrFail();
                    $totalDeleted++;
                    echo "  🗑️  Удален ID: {$dup->id} ({$dup->phone})\n";
                }

                echo "  ✅ notaryId: {$first->notaryId} - обновлено: 1, удалено: " . count($duplicates) . "\n";
                echo "  -------------------------\n";
            }

            $transaction->commit();

            echo "\n✅ ГОТОВО!\n";
            echo "  • Обновлено записей: {$totalUpdated}\n";
            echo "  • Удалено дубликатов: {$totalDeleted}\n";

        } catch (\Exception $e) {
            $transaction->rollBack();
            echo "❌ Ошибка: " . $e->getMessage() . "\n";
            throw $e;
        }
    }

    // Простая нормализация всех телефонов без удаления дубликатов
    public function actionNormalizeOnly()
    {
        echo "=== НОРМАЛИЗАЦИЯ ВСЕХ ТЕЛЕФОНОВ ===\n\n";

        $phones = NotaryProfilePhone::find()->all();
        $updated = 0;

        foreach ($phones as $phone) {
            $normalized = $this->normalizePhone($phone->phone);

            if ($phone->phone !== $normalized) {
                $phone->phone = $normalized;
                $phone->saveOrFail();
                $updated++;
                echo "  ✏️  ID: {$phone->id}: {$phone->phone} -> {$normalized}\n";
            }
        }

        echo "\n✅ Обновлено записей: {$updated}\n";
    }
    */
}
