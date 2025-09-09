<?php

namespace App\Services;

use App\Services\Contracts\ReportServiceInterface;
use App\Services\Traits\HasMachineRelations;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

abstract class BaseReportService implements ReportServiceInterface
{
    use HasMachineRelations;
    /**
     * Get the model class for this service
     */
    abstract protected function getModelClass(): string;

    /**
     * Get the export class for this service
     */
    abstract protected function getExportClass(): string;

    /**
     * Get the default filename for export
     */
    abstract protected function getDefaultExportFilename(): string;

    /**
     * Get the sort column for pagination
     */
    abstract protected function getSortColumn(): string;

    /**
     * Get relations to eager load
     */
    protected function getRelations(): array
    {
        return ['machine'];
    }

    /**
     * Handle machine user relations if needed
     */
    protected function handleMachineUserRelations(Model $model, array $data): void
    {
        // Override in child classes if needed
    }

    public function paginateForIndex(Request $request): LengthAwarePaginator
    {
        $modelClass = $this->getModelClass();
        
        return $modelClass::query()
            ->with($this->getRelations())
            ->latest($this->getSortColumn())
            ->paginate(10)
            ->appends($request->query());
    }

    public function loadWithRelations(Model $model): Model
    {
        return $model->load($this->getRelations());
    }


    public function create(array $data): Model
    {
        $modelClass = $this->getModelClass();
        $model = $modelClass::create($data);
        
        $this->handleMachineUserRelations($model, $data);
        
        return $model;
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);
        
        $this->handleMachineUserRelations($model, $data);
        
        return $model;
    }

    public function delete(Model $model): void
    {
        $model->delete();
    }

    public function export(?string $from, ?string $to, ?string $filename = null): BinaryFileResponse
    {
        $filename = $filename ?? $this->getDefaultExportFilename();
        $exportClass = $this->getExportClass();
        
        return Excel::download(new $exportClass($from, $to), $filename);
    }
}
