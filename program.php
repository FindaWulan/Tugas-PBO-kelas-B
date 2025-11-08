<?php
// ==============================
// Interface dasar untuk struktur data
// ==============================
interface Collection {
    public function add($value);
    public function remove($value);
    public function getAll();
}

// ==============================
// Implementasi List
// ==============================
class MyList implements Collection {
    private $items = [];

    public function add($value) {
        $this->items[] = $value;
    }

    public function remove($value) {
        $index = array_search($value, $this->items);
        if ($index !== false) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
    }

    public function getAll() {
        return $this->items;
    }
}

// ==============================
// Implementasi Queue
// ==============================
class MyQueue implements Collection {
    private $queue = [];

    public function add($value) {
        array_push($this->queue, $value);
    }

    public function remove($value = null) {
        if (!empty($this->queue)) {
            array_shift($this->queue);
        }
    }

    public function getAll() {
        return $this->queue;
    }
}

// ==============================
// Implementasi Hash / Map
// ==============================
class MyHash implements Collection {
    private $map = [];

    public function add($value) {
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $this->map[$k] = $v;
            }
        }
    }

    public function remove($value) {
        if (isset($this->map[$value])) {
            unset($this->map[$value]);
        }
    }

    public function getAll() {
        return $this->map;
    }
}
?>
