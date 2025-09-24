<?php

namespace App\Services;

use App\Models\BackendUser;
use Illuminate\Support\Facades\Hash;

class BackendUserService
{
    public function create(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return BackendUser::create($data);
    }

    public function update($id, array $data)
    {
        $user = BackendUser::find($id);
        if ($user) {
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            $user->update($data);
            return $user;
        }
        return null;
    }

    public function delete($id)
    {
        $user = BackendUser::find($id);
        if ($user) {
            return $user->delete();
        }
        return false;
    }
}
