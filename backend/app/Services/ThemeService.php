<?php

namespace App\Services;

use App\Models\Theme;

class ThemeService
{
    public function getAll()
    {
        return Theme::all();
    }

    public function getByName($name)
    {
        return Theme::where('name', $name)->first();
    }

    public function create(array $data)
    {
        return Theme::create($data);
    }

    public function update($id, array $data)
    {
        $theme = Theme::find($id);
        if ($theme) {
            $theme->update($data);
            return $theme;
        }
        return null;
    }

    public function delete($id)
    {
        $theme = Theme::find($id);
        if ($theme) {
            return $theme->delete();
        }
        return false;
    }
}
