<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\BaseRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\PropertyRepositoryInterface;
use App\Repositories\Interfaces\BlockRepositoryInterface;
use App\Repositories\Interfaces\FloorRepositoryInterface;
use App\Repositories\Interfaces\UnitTypeRepositoryInterface;
use App\Repositories\Interfaces\UnitRepositoryInterface;
use App\Repositories\Interfaces\EmployeeProfileRepositoryInterface;
use App\Repositories\Interfaces\FacilityRepositoryInterface;
use App\Repositories\Interfaces\AssetRepositoryInterface;
use App\Repositories\Interfaces\TicketCategoryRepositoryInterface;
use App\Repositories\Interfaces\TicketRepositoryInterface;
use App\Repositories\Interfaces\WorkOrderRepositoryInterface;
use App\Repositories\BaseRepository;
use App\Repositories\UserRepository;
use App\Repositories\PropertyRepository;
use App\Repositories\BlockRepository;
use App\Repositories\FloorRepository;
use App\Repositories\UnitTypeRepository;
use App\Repositories\UnitRepository;
use App\Repositories\EmployeeProfileRepository;
use App\Repositories\FacilityRepository;
use App\Repositories\AssetRepository;
use App\Repositories\TicketCategoryRepository;
use App\Repositories\TicketRepository;
use App\Repositories\WorkOrderRepository;
use App\Models\User;
use App\Models\Property;
use App\Models\Block;
use App\Models\Floor;
use App\Models\UnitType;
use App\Models\Unit;
use App\Models\EmployeeProfile;
use App\Models\Facility;
use App\Models\Asset;
use App\Models\TicketCategory;
use App\Models\Ticket;
use App\Models\WorkOrder;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(BaseRepositoryInterface::class, BaseRepository::class);
        
        $this->app->bind(UserRepositoryInterface::class, function ($app) {
            return new UserRepository(new User());
        });

        $this->app->bind(PropertyRepositoryInterface::class, function ($app) {
            return new PropertyRepository(new Property());
        });

        $this->app->bind(BlockRepositoryInterface::class, function ($app) {
            return new BlockRepository(new Block());
        });

        $this->app->bind(FloorRepositoryInterface::class, function ($app) {
            return new FloorRepository(new Floor());
        });

        $this->app->bind(UnitTypeRepositoryInterface::class, function ($app) {
            return new UnitTypeRepository(new UnitType());
        });

        $this->app->bind(UnitRepositoryInterface::class, function ($app) {
            return new UnitRepository(new Unit());
        });

        $this->app->bind(EmployeeProfileRepositoryInterface::class, function ($app) {
            return new EmployeeProfileRepository(new EmployeeProfile());
        });

        $this->app->bind(FacilityRepositoryInterface::class, function ($app) {
            return new FacilityRepository(new Facility());
        });

        $this->app->bind(AssetRepositoryInterface::class, function ($app) {
            return new AssetRepository(new Asset());
        });

        $this->app->bind(TicketCategoryRepositoryInterface::class, function ($app) {
            return new TicketCategoryRepository(new TicketCategory());
        });

        $this->app->bind(TicketRepositoryInterface::class, function ($app) {
            return new TicketRepository(new Ticket());
        });

        $this->app->bind(WorkOrderRepositoryInterface::class, function ($app) {
            return new WorkOrderRepository(new WorkOrder());
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
