<?php
declare(strict_types=1);

interface StockableInterface
{
    /** +$stock au stock courant */
    public function addStocks(int $stock): self;

    /** -$stock au stock courant (sans passer sous 0) */
    public function removeStocks(int $stock): self;
}
