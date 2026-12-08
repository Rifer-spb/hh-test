<?php

namespace Shop\Form;

use Core\Entities\Delivery\Delivery;
use Core\Entities\Product\Product;
use Core\Entities\Product\ProductPromoCode;
use Shop\Cart\CartItem;
use yii\base\Model;

class GetCartForm extends Model
{
    public $promoCode;
    public $items = [];
    public $delivery;

    private array $cartItems = [];

    public function rules(): array
    {
        return [
            ['items', 'required'],
            ['items', 'validateItemsStructure'],
            ['promoCode', 'string', 'max' => 255],
            ['promoCode', 'exist',
                'targetClass' => ProductPromoCode::class,
                'targetAttribute' => 'name',
                'message' => 'Такой промокод не найден.'
            ],
            ['delivery', 'integer'],
            ['delivery', 'exist',
                'targetClass' => Delivery::class,
                'targetAttribute' => 'id',
                'message' => 'Доставка не найдена.'
            ],
        ];
    }

    public function validateItemsStructure($attribute, $params): void
    {
        if (!is_array($this->$attribute)) {
            $this->addError($attribute, 'Поле должно быть массивом.');
            return;
        }

        $productIds = [];
        $parsedData = [];

        foreach ($this->$attribute as $index => $item) {
            if (!is_array($item) || !isset($item['id'], $item['quantity'])) {
                $this->addError($attribute, "Элемент #{$index} имеет неверный формат.");
                continue;
            }

            $id = (int)$item['id'];
            $quantity = (int)$item['quantity'];

            if ($id <= 0) {
                $this->addError($attribute, "ID товара в элементе #{$index} некорректен.");
            }
            if ($quantity <= 0) {
                $this->addError($attribute, "Количество товара в элементе #{$index} должно быть больше нуля.");
            }

            $productIds[] = $id;
            $parsedData[$id] = $quantity;
        }

        if ($this->hasErrors($attribute)) {
            return;
        }

        $existingIds = Product::find()
            ->select('id')
            ->where(['id' => array_unique($productIds)])
            ->column();

        $missingIds = array_diff(array_unique($productIds), $existingIds);
        if (!empty($missingIds)) {
            $missingStr = implode(', ', $missingIds);
            $this->addError($attribute, "Товары с ID: {$missingStr} не найдены.");
            return;
        }

        foreach ($parsedData as $id => $quantity) {
            $this->cartItems[] = new CartItem($id, $quantity);
        }
    }

    /**
     * @return CartItem[]
     */
    public function getCartItems(): array
    {
        return $this->cartItems;
    }
}
