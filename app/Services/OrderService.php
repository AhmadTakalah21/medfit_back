<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{
    public function all($num)
    {
        $orders = Order::latest()->paginate($num);
        return $orders;
    }

    public function create($data)
    {
        $order = Order::create($data);
        return $order;
    }

    public function show(string $id)
    {
        $order = Order::findOrFail($id);
        return $order;
    }

    public function update($id, $data)
    {
        $order = Order::whereId($id)->update($data);
        return $order;
    }

    public function destroy(string $id)
    {
        return Order::whereId($id)->delete();
    }
}
