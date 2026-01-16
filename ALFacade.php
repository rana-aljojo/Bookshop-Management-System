<?php
/**
 * Application Logic Layer Facade
 * Bookshop Management System - January 2026
 */
class ALFacade {
    private $salesManager;

    public function __construct($salesManager) {
        $this->salesManager = $salesManager;
    }

    /**
     * Facilitates the book sale process
     */
    public function processBookSale($cartDetails) {
        echo "Validating sale details...";
        return $this->salesManager->processTransaction($cartDetails);
    }

    /**
     * Facilitates retrieving book history or details
     */
    public function getBookHistory($bookId) {
        echo "Accessing inventory history for Book ID: " . $bookId;
    }
}
?>
