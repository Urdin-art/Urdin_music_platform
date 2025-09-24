<?php

namespace App\Services;

use App\Models\Configuration;

class ConfigurationService
{
    public function getAll()
    {
        return Configuration::all();
    }

    public function getByName($name)
    {
        return Configuration::where('name', $name)->first();
    }

    public function create(array $data)
    {
        return Configuration::create($data);
    }

    public function update($id, array $data)
    {
        $config = Configuration::find($id);
        if ($config) {
            $config->update($data);
            return $config;
        }
        return null;
    }

    public function delete($id)
    {
        $config = Configuration::find($id);
        if ($config) {
            return $config->delete();
        }
        return false;
    }
}
