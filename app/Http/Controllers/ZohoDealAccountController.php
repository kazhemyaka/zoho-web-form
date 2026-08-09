<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreZohoDealAccountRequest;
use App\Services\Zoho\ZohoCrmService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class ZohoDealAccountController extends Controller
{
    public function __construct(
        private readonly ZohoCrmService $zohoCrmService,
    ) {
    }

    public function store(StoreZohoDealAccountRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $accountData = array_filter([
            'Account_Name' => $validated['account_name'],
            'Website' => $validated['account_website'] ?? null,
            'Phone' => $validated['account_phone'] ?? null,
        ], static fn ($value) => $value !== null && $value !== '');

        $dealData = array_filter([
            'Deal_Name' => $validated['deal_name'],
            'Stage' => $validated['deal_stage'],
            'Closing_Date' => $validated['deal_closing_date'] ?? null,
        ], static fn ($value) => $value !== null && $value !== '');

        try {
            $result = $this->zohoCrmService->createAccountAndDeal($accountData, $dealData);

            return redirect()
                ->route('zoho.form')
                ->with('success', 'Records created successfully in Zoho CRM.')
                ->with('account_id', $result['account_id'])
                ->with('deal_id', $result['deal_id']);
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Failed to create records in Zoho CRM. Please try again.');
        }
    }
}