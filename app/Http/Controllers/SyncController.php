<?php

namespace App\Http\Controllers;

use App\Models\DamagedMeter;
use App\Models\House;
use App\Models\MeterReading;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class SyncController extends Controller
{
    public function syncReadings(Request $request)
    {
        $user = Auth::user();
        $batchId = (string) Str::uuid();
        $synced = 0;
        $errors = [];

        foreach ($request->readings as $index => $data) {
            $validator = Validator::make($data, [
                'house_id'      => 'required|exists:houses,id',
                'reading_value' => 'required|numeric|min:0',
                'reading_date'  => 'required|date',
                'billing_period'=> 'required|in:january,february,march,april,may,june,july,august,september,october,november,december',
                'billing_year'  => 'required|integer|min:2000|max:2099',
            ]);

            if ($validator->fails()) {
                $errors[] = "Row $index: " . implode(', ', $validator->errors()->all());
                continue;
            }

            $house = House::find($data['house_id']);
            $latestReading = $house->latestReading();
            $prevValue = $latestReading ? $latestReading->reading_value : null;

            if ($prevValue && $data['reading_value'] < $prevValue) {
                $errors[] = "Row $index: reading value lower than previous ($prevValue)";
                continue;
            }

            // No amount_due calculation – system is money‑free
            MeterReading::create([
                'house_id'                => $data['house_id'],
                'user_id'                 => $user->id,
                'reading_value'           => $data['reading_value'],
                'previous_reading'         => $prevValue,
                'reading_date'            => $data['reading_date'],
                'billing_period'          => $data['billing_period'],
                'billing_year'            => $data['billing_year'],
                'latitude'                => $data['latitude'] ?? null,
                'longitude'               => $data['longitude'] ?? null,
                'notes'                   => $data['notes'] ?? null,
                'is_synced_from_offline' => true,
                'sync_batch_id'           => $batchId,
            ]);
            $synced++;
        }

        return response()->json([
            'message' => "Synced $synced readings.",
            'synced'  => $synced,
            'errors'  => $errors,
            'batch_id'=> $batchId,
        ]);
    }

    public function syncDamages(Request $request)
    {
        $userId = Auth::id();
        $synced = 0;
        $errors = [];

        foreach ($request->damages as $index => $data) {
            $validator = Validator::make($data, [
                'house_id'    => 'required|exists:houses,id',
                'description' => 'required|string|max:1000',
            ]);

            if ($validator->fails()) {
                $errors[] = "Row $index: " . implode(', ', $validator->errors()->all());
                continue;
            }

            // Make sure DamagedMeter model has 'is_synced_from_offline' in $fillable
            DamagedMeter::create([
                'house_id'                 => $data['house_id'],
                'reported_by'              => $userId,
                'description'              => $data['description'],
                'reported_at'              => now(),
                'is_synced_from_offline'   => true,
            ]);
            $synced++;
        }

        return response()->json([
            'message' => "Synced $synced damage reports.",
            'synced'  => $synced,
            'errors'  => $errors,
        ]);
    }
     public function syncHouses(Request $request)
    {
        $userId = Auth::id();
        $synced = 0;
        $errors = [];

        foreach ($request->houses as $index => $data) {
            $validator = Validator::make($data, [
                'account_number' => 'required|string|max:50|unique:houses,account_number',
                'customer_name'  => 'required|string|max:255',
                'address'        => 'required|string|max:255',
                'suburb'         => 'nullable|string|max:100',
                'city'           => 'nullable|string|max:100',
                'phone'          => 'nullable|string|max:30',
                'email'          => 'nullable|email|max:255',
                'meter_serial'   => 'nullable|string|max:100',
                'ward_id'        => 'required|exists:wards,id',
            ]);

            if ($validator->fails()) {
                $errors[] = "Row $index: " . implode(', ', $validator->errors()->all());
                continue;
            }

            $status = (Auth::user()->role === 'reader') ? 'pending' : ($data['status'] ?? 'active');
            $submittedBy = Auth::id();

            House::create([
                'account_number' => $data['account_number'],
                'customer_name'  => $data['customer_name'],
                'address'        => $data['address'],
                'suburb'         => $data['suburb'] ?? null,
                'city'           => $data['city'] ?? null,
                'phone'          => $data['phone'] ?? null,
                'email'          => $data['email'] ?? null,
                'meter_serial'   => $data['meter_serial'] ?? null,
                'ward_id'        => $data['ward_id'],
                'status'         => $status,
                'submitted_by'   => $submittedBy,
                'is_synced_from_offline' => true,
            ]);
            $synced++;
        }

        return response()->json([
            'message' => "Synced $synced houses.",
            'synced'  => $synced,
            'errors'  => $errors,
        ]);
    }

}