<?php

namespace App\Http\Controllers;

use App\Models\ChargingSession;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeController extends Controller
{
    /**
     * معالجة إشعارات الـ Webhook القادمة من Stripe
     */
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sig = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sig,
                env('STRIPE_WEBHOOK_SECRET')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        // عند نجاح عملية الدفع عبر الـ Checkout
        if ($event->type === 'checkout.session.completed') {
            $stripeSession = $event->data->object;
            $chargingSessionId = $stripeSession->metadata->charging_session_id ?? null;

            if ($chargingSessionId) {
                $chargingSession = ChargingSession::find($chargingSessionId);

                if ($chargingSession) {
                    // 1. تحديث أو إنشأ سجل الدفع في جدول payments
                    Payment::updateOrCreate(
                        ['charging_session_id' => $chargingSession->id],
                        [
                            'energy_cost' => $chargingSession->final_cost - ($chargingSession->overstay_fee_accrued ?? 0),
                            'overstay_fee' => $chargingSession->overstay_fee_accrued ?? 0,
                            'total_amount' => $chargingSession->final_cost,
                            'payment_method' => 'Stripe',
                            'status' => 'Paid',
                            'paid_at' => Carbon::now(),
                        ]
                    );

                    // 2. تحديث حالة الجلسة والحجز إذا لزم الأمر
                    $chargingSession->update(['charging_status' => 'Completed']);
                    
                    if ($chargingSession->reservation) {
                        $chargingSession->reservation->update(['status' => 'Completed']);

                        // 3. تحرير الشاحن والمقبس نهائياً ليصبحا متاحين (Available)
                        if ($chargingSession->reservation->charger) {
                            $chargingSession->reservation->charger->update(['status' => 'active']);
                        }
                        if ($chargingSession->reservation->connector) {
                            $chargingSession->reservation->connector->update(['status' => 'AVAILABLE']);
                        }
                    }
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * إنشاء جلسة دفع موجهة لتكلفة جلسة الشحن
     */
    public function checkout(Request $request, ChargingSession $session)
    {
        // التأكد من أن التكلفة النهائية موجودة
        if (!$session->final_cost || $session->final_cost <= 0) {
            return redirect()->back()->with('error', 'Invalid session cost for payment.');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $stripeSession = Session::create([

            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd', // العملة بالدولار حسب تعديلك السابق
                    'product_data' => [
                        'name' => 'EV Charging Session # ' . $session->id,
                    ],
                    // Stripe يتوقع المبلغ بالسنت، لذا نضرب في 100
                    'unit_amount' => round($session->final_cost * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success', ['session' => $session->id]) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel', ['session' => $session->id]),
            'metadata' => [
                'charging_session_id' => $session->id,
                'user_id' => $session->reservation->user_id ?? null,
            ]
        ]);

        return redirect($stripeSession->url);
    }

    public function success(Request $request, ChargingSession $session)
    {
    
$checkoutSessionId = $request->query('session_id');

    if ($checkoutSessionId) {
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $stripeSession = Session::retrieve($checkoutSessionId);

        if ($stripeSession->payment_status === 'paid') {
            DB::transaction(function () use ($session, $stripeSession) {
                $totalAmount = round($stripeSession->amount_total / 100, 2);
                $overstayFee = round((float) ($session->overstay_fee ?? 0), 2);
                $energyCost  = max(0, round($totalAmount - $overstayFee, 2));

                Payment::updateOrCreate(
                    ['charging_session_id' => $session->id],
                    [
                        'energy_cost'    => $energyCost,
                        'overstay_fee'   => $overstayFee,
                        'total_amount'   => $totalAmount,
                        'payment_method' => 'stripe',
                        'status'         => 'paid',
                        'paid_at'        => now(),
                    ]
                );

                if ($session->reservation) {
                    $session->reservation->update([
                        'status' => 'Completed',
                    ]);
                }
            });
        }
    }

    return view('content.admin.stripe.success', compact('session')); 
       }

    public function cancel(Request $request, ChargingSession $session)
    {
        return view('content.admin.stripe.cancel', compact('session'));
    }
    }
