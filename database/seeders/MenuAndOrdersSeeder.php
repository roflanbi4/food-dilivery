<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class MenuAndOrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // 1. Статусы заказов
        $statuses = [
            ['code' => 'new',        'name' => 'Новый'],
            ['code' => 'cooking',    'name' => 'Готовится'],
            ['code' => 'delivering', 'name' => 'Передан курьеру'],
            ['code' => 'delivered',  'name' => 'Доставлен'],
            ['code' => 'cancelled',  'name' => 'Отменён'],
        ];
        foreach ($statuses as $status) {
            OrderStatus::firstOrCreate(['code' => $status['code']], $status);
        }

        $stDelivering = OrderStatus::where('code', 'delivering')->first();
        $stDelivered  = OrderStatus::where('code', 'delivered')->first();

        // Берём уже существующих пользователей из твоей БД
        $client  = User::whereHas('role', fn($q) => $q->where('code', 'client'))->first() ?? User::first();
        $manager = User::whereHas('role', fn($q) => $q->where('code', 'manager'))->first() ?? $client;
        $courier = User::whereHas('role', fn($q) => $q->where('code', 'courier'))->first() ?? $client;

        // 2. Адреса клиента (Тюмень)
        $homeAddress = Address::firstOrCreate([
            'user_id' => $client->user_id,
            'city'    => 'Тюмень',
            'street'  => 'ул. Ленина',
            'house'   => '25',
            'flat'    => '14',
        ], [
            'comment' => 'Подъезд 2, этаж 4, домофон 14',
        ]);

        Address::firstOrCreate([
            'user_id' => $client->user_id,
            'city'    => 'Тюмень',
            'street'  => 'ул. Республики',
            'house'   => '94',
            'flat'    => 'офис 302',
        ], [
            'comment' => 'Бизнес-центр, этаж 3, вход со двора',
        ]);

        // 3. Категории меню
        $catBurgers = Category::firstOrCreate(['name' => 'Бургеры'], ['sort_order' => 1]);
        $catPizza   = Category::firstOrCreate(['name' => 'Пицца'],   ['sort_order' => 2]);
        $catSushi   = Category::firstOrCreate(['name' => 'Суши'],    ['sort_order' => 3]);
        $catDrinks  = Category::firstOrCreate(['name' => 'Напитки'], ['sort_order' => 4]);
        $catDessert = Category::firstOrCreate(['name' => 'Десерты'], ['sort_order' => 5]);

        // 4. Блюда с макетов
        $burger = Dish::firstOrCreate(['name' => 'Двойной чизбургер'], [
            'category_id'  => $catBurgers->category_id,
            'description'  => 'Говядина, чеддер, салат, томаты, маринованный огурец, фирменный соус',
            'price'        => 450.00,
            'weight_g'     => 280,
            'image_url'    => 'dishes/cheeseburger.jpg',
            'is_available' => true,
        ]);

        $pizza = Dish::firstOrCreate(['name' => 'Пицца «Пепперони»'], [
            'category_id'  => $catPizza->category_id,
            'description'  => 'Пикантная пепперони, моцарелла, томатный соус, орегано (30 см)',
            'price'        => 650.00,
            'weight_g'     => 450,
            'image_url'    => 'dishes/pepperoni.jpg',
            'is_available' => true,
        ]);

        $sushi = Dish::firstOrCreate(['name' => 'Ролл «Филадельфия»'], [
            'category_id'  => $catSushi->category_id,
            'description'  => 'Свежий лосось, сливочный сыр, огурец, рис, нори (8 штук)',
            'price'        => 450.00,
            'weight_g'     => 260,
            'image_url'    => 'dishes/philadelphia.jpg',
            'is_available' => true,
        ]);

        $fries = Dish::firstOrCreate(['name' => 'Картофель фри'], [
            'category_id'  => $catBurgers->category_id,
            'description'  => 'Золотистый картофель с хрустящей корочкой и морской солью',
            'price'        => 190.00,
            'weight_g'     => 150,
            'image_url'    => 'dishes/fries.jpg',
            'is_available' => true,
        ]);

        $lemonade = Dish::firstOrCreate(['name' => 'Малиновый лимонад'], [
            'category_id'  => $catDrinks->category_id,
            'description'  => 'Освежающий домашний лимонад со свежей малиной, мятой и льдом (400 мл)',
            'price'        => 225.00,
            'weight_g'     => 400,
            'image_url'    => 'dishes/lemonade.jpg',
            'is_available' => true,
        ]);

        // Блюдо в стоп-листе
        Dish::firstOrCreate(['name' => 'Чизкейк с клубникой'], [
            'category_id'  => $catDessert->category_id,
            'description'  => 'Нежный сливочный чизкейк на песочной основе со свежей клубникой',
            'price'        => 320.00,
            'weight_g'     => 180,
            'image_url'    => 'dishes/cheesecake.jpg',
            'is_available' => false,
        ]);

        // 5. Завершённый заказ + отзыв
        $doneOrder = Order::create([
            'user_id'        => $client->user_id,
            'address_id'     => $homeAddress->address_id,
            'courier_id'     => $courier->user_id,
            'status_id'      => $stDelivered->status_id,
            'delivery_price' => 0,
            'payment_method' => 'card_online',
            'comment'        => 'Домофон 14, не звонить в дверь',
        ]);

        OrderItem::create(['order_id' => $doneOrder->order_id, 'dish_id' => $burger->dish_id,   'quantity' => 1, 'price_at_order' => 450.00]);
        OrderItem::create(['order_id' => $doneOrder->order_id, 'dish_id' => $fries->dish_id,    'quantity' => 1, 'price_at_order' => 190.00]);
        OrderItem::create(['order_id' => $doneOrder->order_id, 'dish_id' => $lemonade->dish_id, 'quantity' => 1, 'price_at_order' => 225.00]);

        Payment::create([
            'order_id' => $doneOrder->order_id,
            'amount'   => 865.00,
            'method'   => 'card_online',
            'status'   => 'paid',
            'paid_at'  => now()->subDays(2),
        ]);

        OrderStatusHistory::create([
            'order_id'   => $doneOrder->order_id,
            'status_id'  => $stDelivered->status_id,
            'changed_at' => now()->subDays(2),
            'changed_by' => $courier->user_id,
        ]);

        Review::create([
            'user_id'  => $client->user_id,
            'order_id' => $doneOrder->order_id,
            'dish_id'  => $burger->dish_id,
            'rating'   => 5,
            'comment'  => 'Очень сочный бургер! Привезли горячим за 23 минуты.',
        ]);

        // 6. Активный заказ в пути
        $activeOrder = Order::create([
            'user_id'        => $client->user_id,
            'address_id'     => $homeAddress->address_id,
            'courier_id'     => $courier->user_id,
            'status_id'      => $stDelivering->status_id,
            'delivery_price' => 0,
            'payment_method' => 'card_online',
            'comment'        => 'Домофон 14, не звонить в дверь. Оставьте заказ у двери.',
        ]);

        OrderItem::create(['order_id' => $activeOrder->order_id, 'dish_id' => $burger->dish_id,   'quantity' => 1, 'price_at_order' => 450.00]);
        OrderItem::create(['order_id' => $activeOrder->order_id, 'dish_id' => $sushi->dish_id,    'quantity' => 1, 'price_at_order' => 450.00]);
        OrderItem::create(['order_id' => $activeOrder->order_id, 'dish_id' => $lemonade->dish_id, 'quantity' => 1, 'price_at_order' => 225.00]);

        Payment::create([
            'order_id' => $activeOrder->order_id,
            'amount'   => 1125.00,
            'method'   => 'card_online',
            'status'   => 'paid',
            'paid_at'  => now()->subMinutes(15),
        ]);

        OrderStatusHistory::create([
            'order_id'   => $activeOrder->order_id,
            'status_id'  => $stDelivering->status_id,
            'changed_at' => now()->subMinutes(5),
            'changed_by' => $manager->user_id,
        ]);
    
    }
}
