<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Championship;
use App\Models\Sport;

class HomeController extends Controller
{
    public function index(): void
    {
        $championship = new Championship();
        $featured = $championship->featured();
        $featuredIds = array_map('intval', array_column($featured, 'id'));
        $mostViewed = array_values(array_filter(
            $championship->mostViewed(),
            static fn(array $event): bool => !in_array((int) $event['id'], $featuredIds, true)
        ));
        $this->view('home/index', [
            'title' => 'Campeonatos esportivos regionais',
            'sports' => (new Sport())->all(),
            'featured' => $featured,
            'upcomingCount' => $championship->countUpcoming(),
            'mostViewed' => $mostViewed,
        ]);
    }

    public function privacy(): void
    {
        $this->view('home/privacy', ['title' => 'Política de privacidade']);
    }

    public function terms(): void
    {
        $this->view('home/terms', ['title' => 'Termos de uso']);
    }
}
