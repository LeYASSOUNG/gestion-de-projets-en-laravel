<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public bool $isFullWidth;

    public function __construct(
        public bool $fullWidth = false,
        public bool $full_width = false
    ) {
        $this->isFullWidth = $fullWidth || $full_width;
    }

    public function render(): View
    {
        return view('layouts.guest', [
            'fullWidth' => $this->isFullWidth
        ]);
    }
}
