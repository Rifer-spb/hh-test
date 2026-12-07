<?php

namespace console\controllers;

use yii\console\Controller;
use yii\helpers\Console;
use yii\console\ExitCode;

use Core\UseCase\Pagination;
use Core\UseCase\SearchResult;
use Core\Model\Order\Order;
use Core\Model\Order\OrderStatus;
use Core\Model\PreOrder\PreOrder;
use Core\Model\User\Phys\Phys;
use Manager\Form\Phys\PreOrder\PreOrderSearcherForm;
use yii\db\ActiveQuery;

use Manager\UseCase\Phys\PreOrder\Search\QueryDataMapper;
use Manager\UseCase\Phys\PreOrder\Search\QueryData;


class PreOrderTestController extends Controller
{
    public function __construct(
        $id,
        $module,
        $config = [],
        private QueryDataMapper $queryDataMapper,
        private $started,
    )
    {
        parent::__construct($id, $module, $config);
        $this->started = time();
    }

    private function formatTime(int $seconds): string
    {
        // Используем gmdate для корректной работы с любым количеством часов (больше 23)
        return gmdate('H:i:s', $seconds);
    }

    private function logTime(?int $since = null): void
    {
        $curr = time();

        if ($since !== null) {
            $elapsed = $curr - $since;
            $this->stdout(
                "Time elapsed: " . $this->formatTime($elapsed) . " ({$elapsed}s)\n",
                Console::FG_BLUE
            );
        } else {
            $this->stdout(
                "Current time: " . date('Y-m-d H:i:s', $curr) . "\n",
                Console::FG_BLUE
            );
        }
    }

    private function log($str, $color = null)
    {
        if($color) {
            $this->stdout($str . "\n", $color);
        }
        else {
            $this->stdout($str . "\n");
        }
    }

    public function actionSearchAllPreorders()
    {
        $this->stdout("Тестовый вызов поиска предзаказов.\n", Console::FG_YELLOW);
        $this->logTime();
        $form = new PreOrderSearcherForm();
        $form->load(['legal_id' => 0, 'page' => 1], '');
        $phys = Phys::getById(30);
        $this->execute($form, $phys);
        $this->stdout("Вызов завершен в:.\n", Console::FG_YELLOW);
        $this->logTime();
    }

    public function execute(PreOrderSearcherForm $form, Phys $phys): SearchResult
    {
        $pagination = new Pagination($form->page, $form->limit);
        // for filterWhere() conditions
        $legalId = $form->legal_id != 0 ? form->legal_id : null;
        $queryData = $this->getQueryData($legalId, $phys, $pagination);
        $this->log("formatting..");
        $this->logTime($this->started);
        $items = $this->getResultArray($queryData);
        $pages = $pagination->buildItems($queryData->totalCount);
        $this->logTime($this->started);

        return new SearchResult($items, $pages);
    }

    private function getQueryData(?int $legalId, Phys $phys, Pagination $pagination = null): QueryData
    {
        $this->log("searchAll started");
        $this->logTime($this->started);
        [$preOrders, $totalCount] = $this->searchAll($legalId, $phys->id, $pagination);
        $this->logTime($this->started);

        $this->log("findOrdersQueryData started");
        $this->logTime($this->started);
        $orders = $this->findOrdersQueryData($preOrders, $phys);
        $this->log("findOrdersQueryData finished");
        $this->logTime($this->started);
        $res = new QueryData($totalCount, $preOrders, $orders);
        return $res;
    }

    /**
     * @param PreOrder[] $preOrders
     * @param Phys $phys
     * @return Order[]
     */
    private function findOrdersQueryData(array $preOrders, Phys $phys): array
    {
        $this->log("processing Contacts started");
        $this->logTime($this->started);

        $userContacts = array_map(fn(PreOrder $p) => $p->author->username, $preOrders);
        $userContacts = array_unique(array_filter($userContacts));

        $this->log("processing Contacts finished");
        $this->logTime($this->started);


        return $this->findAllActiveByContacts($userContacts, $phys);
    }

    /**
     * @param QueryData $queryData
     * @return array
     */
    private function getResultArray(QueryData $queryData): array
    {
        return $this->queryDataMapper->mapList(
            $queryData->preOrders,
            $queryData->orders,
        );
    }

    private function searchAll(?int $legalId, int $physId, ?Pagination $pagination = null): array
    {
        $query = PreOrder::find()
            ->alias('p')
            ->joinWith([
                'statusRelation',
                'messengerTheme',
                'author',
                'notaryProfile'
            ])
            ->with([
                'objects' => fn (ActiveQuery $q) => $q->with('files'),
            ])
            ->filterWhere(['p.legal' => $legalId])
            ->byAccess($physId,'p')
            ->orderBy(['p.id' => SORT_DESC]);

        if (!$pagination) {
            return [$query->all(), $query->count()];
        }
        else {
            $query->limit($pagination->getLimit());
            $query->offset($pagination->getOffset());

            $countQuery = PreOrder::find()
                ->alias('p')
                ->filterWhere(['p.legal' => $legalId])
                ->byAccess($physId, 'p');

            return [$query->all(), $countQuery->count()];
        }
    }

    /**
     * @param array $contacts
     * @param Phys $phys
     * @return Order[]
     */
    public function findAllActiveByContacts(array $contacts, Phys $phys): array
    {
        $this->log("findAllActiveByContacts started", Console::FG_RED);
        $this->logTime($this->started);

        $query = Order::find()
            ->alias('o')
            ->joinWith('contactClient c')
            ->with('structure')
            ->where([
                'AND',
                ['IN','c.value', $contacts],
                ['IN','o.status_id',[OrderStatus::STATUS_ACTIVE, OrderStatus::STATUS_MODIFY]]
            ])
            ->byLegalAccess($phys->getId(),'o');

        $res = $query->all();

        $this->log("findAllActiveByContacts finished", Console::FG_RED);
        $this->logTime($this->started);

        return $res;
    }

}