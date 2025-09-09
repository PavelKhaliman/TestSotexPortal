<?php

namespace App\Services\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

interface ReportServiceInterface
{
    public function paginateForIndex(Request $request): LengthAwarePaginator;
    
    public function loadWithRelations(Model $model): Model;
    
    public function getMachinesList(): \Illuminate\Support\Collection;
    
    public function getEmployeesList(): \Illuminate\Support\Collection;
    
    public function create(array $data): Model;
    
    public function update(Model $model, array $data): Model;
    
    public function delete(Model $model): void;
    
    public function export(?string $from, ?string $to, ?string $filename = null): BinaryFileResponse;
}
