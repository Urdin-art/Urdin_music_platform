<?php

namespace App\Services;

use App\Models\Statistic;

class StatisticService
{
    public function getAll()
    {
        return Statistic::all();
    }

    public function create(array $data)
    {
        return Statistic::create($data);
    }

    public function deleteAll()
    {
        return Statistic::truncate();
    }
}
