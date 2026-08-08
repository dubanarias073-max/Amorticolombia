<?php
class ItemManagementController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function getAllItems() {
        return $this->model->getAllItems();
    }
}
?>
