<?php

namespace App;

/** Extra service layer (build variant 2). */
class PortfolioService
{
    public function normalize(string $name): string
    {
        return trim($name);
    }
}
