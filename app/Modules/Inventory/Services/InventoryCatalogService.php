<?php

namespace App\Modules\Inventory\Services;

use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\Supplier;
use App\Models\UnitOfMeasure;
use App\Repositories\MaterialCategoryRepository;
use App\Repositories\MaterialRepository;
use App\Repositories\SupplierRepository;
use App\Repositories\UnitOfMeasureRepository;

class InventoryCatalogService
{
    public function createCategory(array $data): MaterialCategory
    {
        return MaterialCategoryRepository::create($data);
    }

    public function updateCategory(MaterialCategory $category, array $data): MaterialCategory
    {
        $category->update($data);

        return $category->fresh();
    }

    public function createUnit(array $data): UnitOfMeasure
    {
        return UnitOfMeasureRepository::create($data);
    }

    public function updateUnit(UnitOfMeasure $unit, array $data): UnitOfMeasure
    {
        $unit->update($data);

        return $unit->fresh();
    }

    public function createMaterial(array $data): Material
    {
        return MaterialRepository::create($data);
    }

    public function updateMaterial(Material $material, array $data): Material
    {
        $material->update($data);

        return $material->fresh(['category', 'unit']);
    }

    public function createSupplier(array $data): Supplier
    {
        return SupplierRepository::create($data);
    }

    public function updateSupplier(Supplier $supplier, array $data): Supplier
    {
        $supplier->update($data);

        return $supplier->fresh();
    }
}
