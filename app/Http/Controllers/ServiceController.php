<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\Region;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function create()
    {
        $regions = Region::where('is_active', true)->orderBy('name')->get();

        return view('service-request', compact('regions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'service_type' => 'required|string|max:255',
            'device_info' => 'nullable|string|max:255',
            'issue_description' => 'nullable|string|max:3000',
            'address' => 'nullable|string|max:500',
            'region_id' => 'nullable|exists:regions,id',
            'preferred_date' => 'nullable|date',
            'preferred_time' => 'nullable|string|max:100',
            'image' => 'nullable|file|max:10240',
        ]);

        $defaultRegionId = $validated['region_id'] ?? Region::where('is_active', true)->first()?->id;

        // Customer Record
        $customer = Customer::firstOrCreate(
            ['phone' => $validated['customer_phone']],
            [
                'name' => $validated['customer_name'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'] ?? 'İstanbul',
                'region_id' => $defaultRegionId,
            ]
        );

        $data = $request->except(['image', 'email']);
        $data['customer_id'] = $customer->id;
        $data['region_id'] = $defaultRegionId;
        $data['address'] = $validated['address'] ?? ($validated['customer_name'].' - Proje Talebi');
        $data['preferred_date'] = $validated['preferred_date'] ?? now()->addDays(3)->toDateString();
        $data['preferred_time'] = $validated['preferred_time'] ?? 'Mesai Saatleri (09:00 - 18:00)';
        $data['status'] = 'Yeni Talep';

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('service_requests', 'public');
        }

        $serviceRequest = ServiceRequest::create($data);

        // Lead Record
        Lead::create([
            'name' => $validated['customer_name'],
            'phone' => $validated['customer_phone'],
            'district' => $validated['address'] ?? null,
            'source' => 'project_quote_form',
            'prize_won' => $validated['service_type'],
            'status' => 'new',
            'notes' => 'Proje: '.$validated['service_type'].' | Platform: '.($validated['device_info'] ?? '-').' | Özet: '.($validated['issue_description'] ?? '-'),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('service.create')->with('success', 'Proje ve teklif talebiniz başarıyla alındı. Uzman ekibimiz brief detaylarınızı inceleyip en geç 24 saat içinde sizinle iletişime geçecektir.');
    }
}
