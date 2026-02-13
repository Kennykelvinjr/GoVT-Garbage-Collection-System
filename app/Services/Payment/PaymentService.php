<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Models\Household;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentService
{
    public function recordPayment(Household $household, User $recorder, float $amount, $date)
    {
        return DB::transaction(function () use ($household, $recorder, $amount, $date) {
            // Business Rule: Ensure recorder belongs to same company as household
            if ($recorder->company_id !== $household->company_id && !$recorder->hasRole('government_admin') && !$recorder->hasRole('super_admin')) {
                throw new \Exception("Unauthorized: You can only record payments for your company's households.");
            }

            // Business Rule: Prevent duplicate payments for same household & month
            $paymentDate = Carbon::parse($date);
            $existingPayment = Payment::where('household_id', $household->id)
                ->whereYear('payment_date', $paymentDate->year)
                ->whereMonth('payment_date', $paymentDate->month)
                ->exists();

            if ($existingPayment) {
                throw new \Exception("Duplicate Payment: A payment for this household already exists for this month.");
            }

            $payment = Payment::create([
                'household_id' => $household->id,
                'company_id' => $household->company_id,
                'ward_id' => $household->street->ward_id,
                'created_by' => $recorder->id,
                'amount' => $amount,
                'payment_date' => $date,
            ]);

            // Audit Logging
            AuditLog::create([
                'user_id' => $recorder->id,
                'action' => 'create_payment',
                'affected_model' => Payment::class,
                'affected_model_id' => $payment->id,
                'new_values' => $payment->toArray(),
            ]);

            return $payment;
        });
    }

    public function getPaymentsForCompany($companyId)
    {
        return Payment::where('company_id', $companyId)->latest()->get();
    }
}
