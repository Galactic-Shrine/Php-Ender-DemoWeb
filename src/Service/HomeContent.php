<?php
declare(strict_types=1);
namespace App\Service;
final class HomeContent
{
    public function Features(): array
    {
        return [
            ['number' => '01', 'icon' => 'W', 'title' => 'demo.card1_title', 'description' => 'demo.card1_body'],
            ['number' => '02', 'icon' => 'A', 'title' => 'demo.card2_title', 'description' => 'demo.card2_body'],
            ['number' => '03', 'icon' => 'C', 'title' => 'demo.card3_title', 'description' => 'demo.card3_body'],
        ];
    }
}
