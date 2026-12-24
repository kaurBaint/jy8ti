<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use App\Models\SanctuaryBooking;
use App\Models\SanctuaryInquiry;
use App\Models\SanctuaryOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SanctuaryActionController extends Controller
{
    public function storeBooking(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        SanctuaryBooking::create($validated);

        return response()->json([
            'status' => 'ok',
            'message' => '🌿 Spot Reserved! Check your inbox for your sanctuary pass.',
        ]);
    }

    public function storeTrial(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        SanctuaryInquiry::create([
            'kind' => 'trial',
            'subject' => '7-Day Free Trial',
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => '✨ Welcome! Your 7-Day Free Trial is now active.',
        ]);
    }

    public function storeFreebie(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        SanctuaryInquiry::create([
            'kind' => 'freebie',
            'subject' => $validated['subject'],
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => '📩 Sent! Your free resource is waiting in your inbox.',
        ]);
    }

    public function storeConcierge(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        SanctuaryInquiry::create([
            'kind' => 'concierge',
            'subject' => 'Direct Studio Concierge',
            'name' => $validated['name'],
            'message' => $validated['message'],
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => '💬 Message received! Our studio concierge will reply shortly.',
        ]);
    }

    public function storeNewsletter(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'interest' => ['nullable', 'string', 'max:50'],
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => $validated['email']],
            [
                'first_name' => $validated['first_name'],
                'interest' => $validated['interest'] ?? 'all',
            ]
        );

        return response()->json([
            'status' => 'ok',
            'message' => '🌿 Welcome to Sunday Letters! Check your inbox for your welcome note.',
        ]);
    }

    public function storeCheckout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.id' => ['required', 'string'],
            'items.*.title' => ['required', 'string'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.type' => ['required', 'string'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'promo_code' => ['nullable', 'string', 'max:50'],
        ]);

        $subtotal = collect($validated['items'])->sum(fn ($item) => (int) $item['price'] * (int) $item['qty']);
        $promoValid = strtoupper((string) ($validated['promo_code'] ?? '')) === 'PRANA10';
        $discount = $promoValid ? (int) round($subtotal * 0.1) : 0;
        $total = max(0, $subtotal - $discount);

        $order = SanctuaryOrder::create([
            'items' => $validated['items'],
            'promo_code' => $promoValid ? 'PRANA10' : null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
        ]);

        return response()->json([
            'status' => 'ok',
            'order_id' => $order->id,
            'total' => $total,
        ]);
    }
}
