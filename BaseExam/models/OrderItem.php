<?php

class OrderItem extends BaseModel
{
    protected $table = 'order_items';

    public function getByOrder($orderId)
    {
        $sql = "SELECT oi.*, p.name as product_name, p.image as product_image 
                FROM {$this->table} oi 
                LEFT JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (order_id, product_id, quantity, price) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['order_id'],
            $data['product_id'],
            $data['quantity'],
            $data['price']
        ]);
    }

    public function deleteByOrder($orderId)
    {
        $sql = "DELETE FROM {$this->table} WHERE order_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$orderId]);
    }
} 