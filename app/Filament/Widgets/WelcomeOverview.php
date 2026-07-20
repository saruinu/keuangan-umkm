<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeOverview extends Widget
{
    protected string $view = 'filament.widgets.welcome-overview';

    protected int | string | array $columnSpan = '2';
}
