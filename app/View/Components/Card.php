<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card extends Component
{
    /**
     * Propiedades públicas accesibles en la plantilla Blade
     */
    public string $image;
    public string $title;
    public string $alt;
    public string $badge;

    /**
     * Inicializar las variables que recibe la Card
     */
    public function __construct(
        string $image,
        string $title,
        string $alt = 'Imagen de tarjeta',
        string $badge = ''
    ) {
        $this->image = $image;
        $this->title = $title;
        $this->alt   = $alt;
        $this->badge = $badge;
    }

    public function render(): View|Closure|string
    {
        return view('components.card');
    }
}
