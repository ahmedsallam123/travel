<?php

namespace App\Traits;

use Exception;
use GuzzleHttp\Client;
use App\Models\PaymentLog;

use App\Models\ReservationPayment;
use Illuminate\Support\Facades\Log;

trait PayMobTrait
{
    protected function generatePaymentUrl($total_price, $reservation_id, $modelName, $module)
    {
        try {
            // Get user data
            $name = auth()->user()->name;

            if (!is_array($name)) {
                $name = explode(' ', (string) $name);
            }

            $first_name = $name[0] ?? '';
            $last_name = $name[1] ?? $first_name;
            $phone = $this->formatPhone(auth()->user()->phone ?? null);

            // Step 1: Get Authentication Token
            $authClient = new Client([
                'base_uri' => 'https://accept.paymob.com/api/auth/tokens',
                'timeout' => 5,
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    "username" => config('services.paymob.username'),
                    "password" => config('services.paymob.password')
                ]

            ]);

            $authResponse = $authClient->request('POST');
            $authData = json_decode($authResponse->getBody()->getContents());

            $paymentClient = new Client([
                'base_uri' => 'https://accept.paymob.com/api/ecommerce/payment-links',
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $authData->token
                ],
                'json' => [
                    "amount_cents" => (int) ($total_price * 100),
                    "currency" => "EGP",
                    "is_live" => false,
                    "payment_methods" => [
                        config('services.paymob.integration_id')
                    ],
                    "full_name" => $first_name . ' ' . $last_name,
                    "email" => auth()->user()->email,
                    "phone_number" => $phone,
                ],
            ]);

            $paymentResponse = $paymentClient->request('POST');
            $paymentData = json_decode($paymentResponse->getBody()->getContents(), true);

            // updateOrCreate: on retry, update the same row with the new reference_id.
            // Do NOT include transaction_id here — never overwrite a valid confirmed transaction_id.
            ReservationPayment::updateOrCreate(
                [
                    'reservationable_id' => $reservation_id,
                    'reservationable_type' => $modelName,
                ],
                [
                    'reference_id' => $paymentData['order'],
                    'module' => $module,
                    'payment_status' => $paymentData['state'] == 'created' ? 0 : 1,
                    'payment_response' => json_encode($paymentData),
                    'total_price' => $total_price,
                    // transaction_id intentionally omitted — preserve any existing confirmed value
                ]
            );

            return [
                'success' => true,
                'payment_url' => $paymentData['client_url'],
                'order_id' => $paymentData['order']
            ];
        } catch (Exception $e) {
            Log::error('PayMob Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }


    public function checkPaymentStatus($orderId)
    {
        try {
            $client = new Client([
                'base_uri' => 'https://accept.paymob.com/api/',
                'timeout' => 5,
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            // Authenticate and get the token
            $authResponse = $client->request('POST', 'auth/tokens', [
                'json' => [
                    "username" => config('services.paymob.username'),
                    "password" => config('services.paymob.password')
                ]
            ]);

            $authData = json_decode($authResponse->getBody()->getContents());

            // Transaction inquiry
            $inquiryResponse = $client->request('POST', 'ecommerce/orders/transaction_inquiry', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $authData->token
                ],
                'json' => [
                    "order_id" => $orderId
                ]
            ]);

            $inquiryData = json_decode($inquiryResponse->getBody()->getContents(), true);
            $transactionId = $inquiryData['id'] ?? null;

            $isPaid = !empty($inquiryData['success']) ? 1 : 0;
            $reservationPayment = ReservationPayment::where('reference_id', $orderId)->latest('id')->first();
            $reservationPayment->payment_status = $isPaid;
            $reservationPayment->transaction_id = $transactionId;
            $reservationPayment->save();


            $paymentLog = new PaymentLog();
            $paymentLog->payment_reservation_id = $reservationPayment->id;
            $paymentLog->log = json_encode($inquiryData);
            $paymentLog->status = $isPaid;
            $paymentLog->save();

            return $inquiryData['success'];
        } catch (\Exception $e) {
            Log::error("Error checking payment status: " . $e->getMessage());
            return false;
        }
    }


    private function formatPhone(?string $phone): string
    {
        $dummy = '+20100000000';

        if (empty($phone)) {
            return $dummy;
        }

        // Keep only digits and a possible leading '+'
        $cleaned = preg_replace('/[^\d+]/', '', $phone);

        if (empty($cleaned)) {
            return $dummy;
        }

        // Already in international format: +2XXXXXXXXXX
        if (str_starts_with($cleaned, '+2')) {
            return $cleaned;
        }

        // 002XXXXXXXXXX  →  +2XXXXXXXXXX
        if (str_starts_with($cleaned, '002')) {
            return '+' . substr($cleaned, 2);
        }

        // Local Egyptian mobile: 01XXXXXXXXX (11 digits)  →  +201XXXXXXXXX
        if (str_starts_with($cleaned, '01') && strlen($cleaned) === 11) {
            return '+2' . $cleaned;
        }

        // Without '+' but with country code: 201XXXXXXXXX (12 digits)
        if (str_starts_with($cleaned, '2') && strlen($cleaned) === 12) {
            return '+' . $cleaned;
        }

        // Anything else — return dummy to avoid API rejection
        return $dummy;
    }
}
