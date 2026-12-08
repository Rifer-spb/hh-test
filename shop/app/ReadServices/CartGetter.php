<?php

namespace Shop\ReadServices;

use Core\Entities\Delivery\Delivery;
use Core\Entities\Product\Product;
use Core\Entities\User\Client;
use Core\Finders\OrderPromoFinder;
use Core\Finders\ProductPromoCodeFinder;
use Core\Helpers\PriceHelper;
use Shop\Form\GetCartForm;

class CartGetter
{
    /**
     * @param Client $user
     * @param GetCartForm $form
     * @return array
     */
    public function get(Client $user, GetCartForm $form): array
    {
        $productIds = array_column($form->getCartItems(), 'productId');
        $productGroups = $this->getProducts($productIds);

        $result = [];
        $totalPrice = 0;

        $this->buildCartGroups($result, $productGroups, $totalPrice);
        $this->buildTotalPrice($result, $totalPrice, $user, $form->promoCode);
        $this->buildDelivery($result, (int)$form->delivery);

        $result['personal_discount'] = $user->discount;

        return $result;
    }

    /**
     * @param array<int> $productIds
     * @return Product[]
     */
    private function getProducts(array $productIds): array
    {
        $products = Product::find()
            ->alias('p')
            ->with([
                'legal',
                'categories.discounts',
                'categories.parent.discounts'
            ])
            ->joinWith(['categories c'])
            ->where(['p.id' => $productIds])
            ->andWhere(['c.display' => true])
            ->all();

        $result = [];
        foreach ($products as $product) {
            $result[$product->legal_id][] = $product;
        }

        return array_values($result);
    }

    private function buildCartGroups(array &$result, array $productGroups, &$totalPrice) : void
    {
        $cartGroups = [];

        foreach ($productGroups as $productGroup) {
            $groupTotalPrice = 0;
            $products = [];

            /** @var Product[] $productGroup */
            foreach ($productGroup as $product) {
                $price = $product->getDiscountPrice();

                $products[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'priceDiscount' => $price
                ];

                $groupTotalPrice += $price;
            }

            $cartGroups[] = ['products' => $products, 'totalPrice' => $groupTotalPrice];

            $totalPrice += $groupTotalPrice;
        }

        $result['groups'] = $cartGroups;
    }

    private function buildTotalPrice(array &$result, float $totalPrice, Client $user, ?string $promoCode): void
    {
        $totalPrice = PriceHelper::getDiscountPrice($totalPrice, $user->discount);

        if ($promoCode) {
            $promoModel = ProductPromoCodeFinder::getByName($promoCode);

            if (! $promoModel->isExpired()) {
                $minPrice = $promoModel->min_price ?? 0;

                if ($minPrice > 0) {
                    if ($totalPrice >= $minPrice) {
                        $totalPrice = PriceHelper::getDiscountPrice($totalPrice, $promoModel->value);
                    }
                } else {
                    $totalPrice = PriceHelper::getDiscountPrice($totalPrice, $promoModel->value);
                }
            }
        }

        $result['totalPrice'] = $totalPrice;
    }

    private function buildDelivery(array &$result, ?int $delivery): void
    {
        if (! $delivery) {
            return;
        }

        $delivery = Delivery::getById($delivery);

        if (! $delivery->isExpress()) {
            $orderPromo = OrderPromoFinder::getParams();

            $isHasMinOrderSumSalePrice =
                $orderPromo->min_sum_sale_price > 0
                && $result['totalPrice'] >= $orderPromo->min_sum_sale_price;

            if ($isHasMinOrderSumSalePrice) {
                $result['delivery']['price'] = 0;
                return;
            }
        }

        $result['delivery']['price'] = $delivery->price;
        $result['totalPrice'] += $delivery->price;
    }
}
