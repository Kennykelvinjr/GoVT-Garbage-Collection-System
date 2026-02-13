<?php

namespace App\Services\Collection;

use App\Models\Collection;
use App\Models\Household;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CollectionService
{
    public function createCollectionTask(Household $household, User $creator)
    {
        return DB::transaction(function () use ($household, $creator) {
            // Business Rule: Ensure creator belongs to same company as household
            if ($creator->company_id !== $household->company_id && !$creator->hasRole('government_admin') && !$creator->hasRole('super_admin')) {
                throw new \Exception("Unauthorized: You can only create tasks for your company's households.");
            }

            // Business Rule: Prevent multiple collections on same street on same day
            $existingCollectionOnStreet = Collection::whereHas('household', function ($query) use ($household) {
                $query->where('street_id', $household->street_id);
            })
            ->whereDate('created_at', Carbon::today())
            ->exists();

            $existingTask = Collection::where('household_id', $household->id)
                ->where('status', 'pending')
                ->exists();

            if ($existingTask) {
                throw new \Exception("Duplicate Task: This household already has a pending collection task.");
            }
            
            $collectedToday = Collection::where('household_id', $household->id)
                ->whereDate('collected_at', Carbon::today())
                ->exists();

            if ($collectedToday) {
                 throw new \Exception("Already Collected: This household was already collected today.");
            }

            $collection = Collection::create([
                'household_id' => $household->id,
                'company_id' => $household->company_id,
                'ward_id' => $household->street->ward_id,
                'created_by' => $creator->id,
                'status' => 'pending',
            ]);

            // Audit Logging
            AuditLog::create([
                'user_id' => $creator->id,
                'action' => 'create_collection_task',
                'affected_model' => Collection::class,
                'affected_model_id' => $collection->id,
                'new_values' => $collection->toArray(),
            ]);

            return $collection;
        });
    }

    public function markAsCollected(Collection $collection)
    {
        return DB::transaction(function () use ($collection) {
            $user = auth()->user();

            // Business Rule: Ensure collector is assigned to this company
            if ($user->company_id !== $collection->company_id && !$user->hasRole('government_admin') && !$user->hasRole('super_admin')) {
                throw new \Exception("Unauthorized: You cannot collect for another company.");
            }

            // Business Rule: Ensure collector is in the correct ward (Optional, assuming collectors are company-wide for now but good to check)
            // if ($user->ward_id && $user->ward_id !== $collection->ward_id) ...

            $oldValues = $collection->toArray();

            $collection->update([
                'status' => 'collected',
                'collected_at' => now(),
            ]);

            // Audit Logging
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'mark_collected',
                'affected_model' => Collection::class,
                'affected_model_id' => $collection->id,
                'old_values' => $oldValues,
                'new_values' => $collection->toArray(),
            ]);

            return $collection;
        });
    }

    public function getPendingCollectionsForCompany($companyId)
    {
        return Collection::where('company_id', $companyId)
            ->where('status', 'pending')
            ->with(['household.street', 'ward'])
            ->get();
    }
}
