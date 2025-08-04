<?php

class Cart extends BaseModel
{
    protected $table = 'cart';

    public function getByUser($userId)
    {
        $sql = "SELECT c.*, p.name, p.price, p.sale_price, p.image 
                FROM {$this->table} c 
                JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getItem($userId, $productId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId, $productId]);
        return $stmt->fetch();
    }

    public function add($userId, $productId, $quantity = 1)
    {
        $existingItem = $this->getItem($userId, $productId);
        
        if ($existingItem) {
            // Cập nhật số lượng
            $sql = "UPDATE {$this->table} SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$quantity, $userId, $productId]);
        } else {
            // Thêm mới
            $sql = "INSERT INTO {$this->table} (user_id, product_id, quantity) VALUES (?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$userId, $productId, $quantity]);
        }
    }

    public function updateQuantity($userId, $productId, $quantity)
    {
        if ($quantity <= 0) {
            return $this->remove($userId, $productId);
        }
        
        $sql = "UPDATE {$this->table} SET quantity = ? WHERE user_id = ? AND product_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$quantity, $userId, $productId]);
    }

    public function remove($userId, $productId)
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ? AND product_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$userId, $productId]);
    }

    public function clear($userId)
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$userId]);
    }

    public function getTotal($userId)
    {
        $items = $this->getByUser($userId);
        $total = 0;
        
        foreach ($items as $item) {
            $price = $item['sale_price'] ?: $item['price'];
            $total += $price * $item['quantity'];
        }
        
        return $total;
    }

    public function getCount($userId)
    {
        $sql = "SELECT SUM(quantity) as count FROM {$this->table} WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }
} 