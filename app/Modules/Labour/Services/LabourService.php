<?php

namespace App\Modules\Labour\Services;

use App\Models\Labourer;
use App\Models\User;
use App\Repositories\LabourerRepository;

class LabourService
{
    public function createLabourer(array $data, User $actor): Labourer
    {
        $data['created_by'] = $actor->id;
        $data['updated_by'] = $actor->id;

        return LabourerRepository::create($data);
    }

    public function updateLabourer(Labourer $labourer, array $data, User $actor): Labourer
    {
        $data['updated_by'] = $actor->id;
        $labourer->update($data);

        return $labourer->fresh();
    }
}
