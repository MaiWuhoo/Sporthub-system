<?php

namespace App\View\Components\home;

use App\Providers\Traits\HasProfileImage;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Layout extends Component
{
    use HasProfileImage;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->setProfileImage();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.home.layout', [
            'profileImage' => $this->profileImage,
        ]);
    }
}
