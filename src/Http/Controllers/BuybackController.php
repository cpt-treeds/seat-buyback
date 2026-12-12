<?php

namespace EveBuyback\Http\Controllers;

use EveBuyback\Models\BuybackSubmission;
use EveBuyback\Services\ItemsParser;
use EveBuyback\Services\JaniceClient;
use EveBuyback\Services\JanicePriceMapper;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Throwable;

class BuybackController extends Controller
{
    public function index(Request $request)
    {
        return view('buyback::index', [
            'submissions' => BuybackSubmission::where('user_id', $request->user()->getAuthIdentifier())->latest()->paginate(10),
            'locations' => collect(config('buyback.locations', []))->filter(fn ($v) => $v['enabled'] ?? false),
            'percentage' => (float) config('buyback.percentage', 90),
        ]);
    }

    public function store(Request $request, ItemsParser $parser, JaniceClient $janice, JanicePriceMapper $mapper)
    {
        $validated = $request->validate([
            'items' => ['required', 'string', 'min:2', 'max:50000'],
            'location' => ['required', 'string', 'max:120'],
            'contract_reference' => ['nullable', 'string', 'max:255'],
        ]);

        abort_unless(array_key_exists($validated['location'], config('buyback.locations', [])), 422);

        try {
            $requestedItems = $parser->parse($validated['items']);
            if ($requestedItems === []) {
                return back()->withInput()->withErrors(['items' => 'No valid item rows were found.']);
            }

            $payload = $janice->appraise($parser->toJaniceInput($requestedItems));
            $items = $mapper->normalize($payload, $requestedItems);
            $marketTotal = array_sum(array_column($items, 'total_price'));
            $percentage = (float) config('buyback.percentage', 90);
            $offerTotal = round($marketTotal * $percentage / 100, 2);

            if ($offerTotal < (float) config('buyback.minimum_payout', 0)) {
                return back()->withInput()->withErrors([
                    'items' => 'The calculated buyback offer is below the minimum payout.',
                ]);
            }

            $submission = DB::transaction(fn () => BuybackSubmission::create([
                'user_id' => $request->user()->getAuthIdentifier(),
                'location' => $validated['location'],
                'raw_items' => $validated['items'],
                'items' => $items,
                'janice_payload' => $payload,
                'market_total' => $marketTotal,
                'offer_total' => $offerTotal,
                'percentage' => $percentage,
                'status' => 'pending',
                'contract_reference' => $validated['contract_reference'] ?? null,
            ]));

            return redirect()->route('buyback.show', $submission)->with('success', 'Buyback request submitted.');
        } catch (Throwable $e) {
            report($e);
            return back()->withInput()->withErrors([
                'items' => 'Appraisal could not be completed. Check the item list or contact an administrator.',
            ]);
        }
    }

    public function show(BuybackSubmission $submission, Request $request)
    {
        $isOwner = (int) $submission->user_id === (int) $request->user()->getAuthIdentifier();
        $isAdmin = in_array((int) $request->user()->getAuthIdentifier(), config('buyback.admin_user_ids', []), true);
        abort_unless($isOwner || $isAdmin, 403);

        return view('buyback::show', compact('submission'));
    }

    public function adminIndex()
    {
        return view('buyback::admin.index', [
            'submissions' => BuybackSubmission::latest()->paginate(25),
        ]);
    }

    public function updateStatus(Request $request, BuybackSubmission $submission)
    {
        $data = $request->validate([
            'status' => ['required', 'in:accepted,paid,rejected'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'status' => $data['status'],
            'admin_note' => $data['admin_note'] ?? null,
            'processed_by' => $request->user()->getAuthIdentifier(),
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Buyback status updated.');
    }
}
