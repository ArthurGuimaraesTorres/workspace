<?php

    class SellerController
    {
        private User $userModel;
        private Sale $saleModel;
        private Motorcycle $motorcycleModel;

        public function __construct(PDO $pdo)
        {
            $this->userModel = new User($pdo);
            $this->saleModel = new Sale($pdo);
            $this->motorcycleModel = new Motorcycle($pdo);
        }
    }

?>