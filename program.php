<?php
interface Collection {
    public function add($item);
    public function remove($item);
    public function getAll();
}

class MyList implements Collection {
    private $items = [];

    public function add($item) {
        $this->items[] = $item;
    }

    public function remove($item) {
        $index = array_search($item, $this->items);
        if ($index !== false) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
    }

    public function getAll() {
        return $this->items;
    }
}

class MyQueue implements Collection {
    private $queue = [];

    public function add($item) {
        array_push($this->queue, $item);
    }

    public function remove($item = null) {
        if (!empty($this->queue)) {
            array_shift($this->queue);
        }
    }

    public function getAll() {
        return $this->queue;
    }
}

class MyHash implements Collection {
    private $data = [];

    public function add($item) {
        if (is_array($item)) {
            foreach ($item as $key => $value) {
                // Tambahkan data baru / timpa kalau key sama
                $this->data[$key] = $value;
            }
        }
    }

    public function remove($key) {
        if (array_key_exists($key, $this->data)) {
            unset($this->data[$key]);
        }
    }

    public function getAll() {
        return $this->data;
    }
}
?>