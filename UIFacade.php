<?php
/**
 * User Interface Layer Facade
 * Bookshop Management System - January 2026
 */
class UIFacade {
    private $alFacade;

    public function __construct($alFacade) {
        $this->alFacade = $alFacade;
    }

    /**
     * Displays the main Login screen
     */
    public function showLoginPage() {
        echo "Displaying Login Screen...";
    }

    /**
     * Facilitates the book sale process from the UI
     */
    public function submitSaleOrder($cartDetails) {
        return $this->alFacade->processBookSale($cartDetails);
    }
}
?>
