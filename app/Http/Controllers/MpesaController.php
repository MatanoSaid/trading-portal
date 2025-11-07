<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    public function callback(Request $request)
    {
        $data = $request->all();
        Log::info('M-Pesa Callback Received:', $data);

        $stk = $data['Body']['stkCallback'] ?? null;

        if ($stk && ($stk['ResultCode'] ?? 1) == 0) {
            $meta = collect($stk['CallbackMetadata']['Item'] ?? []);

            $transactionId = $meta->where('Name', 'MpesaReceiptNumber')->first()['Value'] ?? null;
            $phone = $meta->where('Name', 'PhoneNumber')->first()['Value'] ?? null;
            $amount = $meta->where('Name', 'Amount')->first()['Value'] ?? null;

            $checkoutId = $stk['CheckoutRequestID'] ?? null;

            if ($checkoutId && $transactionId) {
                $payment = Payment::where('checkout_request_id', $checkoutId)->first();

                if ($payment) {
                    $payment->update([
                        'status' => 'paid',
                        'transaction_id' => $transactionId,
                    ]);
                    Log::info("Payment {$payment->id} marked as successful. Receipt: {$transactionId}");
                }
            }
        } else {
            $resultCode = $stk['ResultCode'] ?? 'Unknown';
            $resultDesc = $stk['ResultDesc'] ?? 'No description';
            Log::warning("M-Pesa Payment Failed: {$resultCode} - {$resultDesc}");
        }

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted',
        ]);
    }
}
