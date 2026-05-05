<?php

namespace App\View\Components;

use App\Models\User;
use Illuminate\View\Component;

class Avatar extends Component
{
    public function __construct(
        public User $user,
        public int $size = 36
    ) {}

    public function render()
    {
        return view('components.avatar');
    }
}
