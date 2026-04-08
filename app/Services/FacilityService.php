<?php

namespace App\Services;

use App\Repositories\Interfaces\FacilityRepositoryInterface;

class FacilityService extends BaseService
{
    public function __construct(FacilityRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function attachToProperty(int $facilityId, int $propertyId)
    {
        $facility = $this->getById($facilityId);
        $facility->properties()->syncWithoutDetaching([$propertyId]);
        return $facility->load('properties');
    }

    public function detachFromProperty(int $facilityId, int $propertyId)
    {
        $facility = $this->getById($facilityId);
        $facility->properties()->detach($propertyId);
        return $facility->load('properties');
    }
}
