<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Property;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Create Stripe checkout session
     */
    public function createCheckoutSession(Request $request)
    {
        try {
            $request->validate([
                'property_id' => 'required|exists:properties,id',
                'check_in' => 'required|date',
                'check_out' => 'required|date|after:check_in',
                'guests' => 'required|integer|min:1',
                'total_price' => 'required|numeric|min:1'
            ]);

            $property = Property::findOrFail($request->property_id);
            
            // Verify the total price calculation
            $checkIn = new \DateTime($request->check_in);
            $checkOut = new \DateTime($request->check_out);
            $nights = $checkIn->diff($checkOut)->days;
            $pricePerNight = $property->price ?? 299; // fallback to default if price missing
            $calculatedTotal = $nights * $pricePerNight;
            
            if (abs($calculatedTotal - $request->total_price) > 0.01) {
                return response()->json(['error' => 'Price mismatch'], 400);
            }

            // Create pending booking
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'property_id' => $property->id,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'guests' => $request->guests,
                'nights' => $nights,
                'total_price' => $request->total_price,
                'status' => 'pending'
            ]);

            // Create Stripe checkout session
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $property->title,
                            'description' => "Booking for {$nights} nights at {$property->location}",
                            'images' => [$property->main_image ?? 'https://via.placeholder.com/400x300'],
                        ],
                        'unit_amount' => $request->total_price * 100, // Stripe expects cents
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}&booking_id=' . $booking->id,
                'cancel_url' => route('stripe.cancel') . '?booking_id=' . $booking->id,
                'metadata' => [
                    'booking_id' => $booking->id,
                    'property_id' => $property->id,
                    'user_id' => Auth::id(),
                ],
                'customer_email' => Auth::user()->email,
                'billing_address_collection' => 'required',
            ]);

            // Store session ID in booking
            $booking->update(['stripe_session_id' => $session->id]);

            return response()->json([
                'checkout_url' => $session->url,
                'session_id' => $session->id,
                'booking_id' => $booking->id
            ]);

        } catch (\Exception $e) {
            Log::error('Stripe checkout session creation failed: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Unable to create payment session. Please try again.'
            ], 500);
        }
    }

    /**
     * Handle successful payment
     */
    public function success(Request $request)
    {
        try {
            $sessionId = $request->get('session_id');
            $bookingId = $request->get('booking_id');

            if (!$sessionId || !$bookingId) {
                return redirect()->route('listings')
                               ->with('error', 'Invalid payment session.');
            }

            // Retrieve the session from Stripe
            $session = Session::retrieve($sessionId);
            
            if ($session->payment_status !== 'paid') {
                return redirect()->route('listings')
                               ->with('error', 'Payment was not completed.');
            }

            // Find the booking
            $booking = Booking::findOrFail($bookingId);
            
            // Update booking status
            $booking->update([
                'status' => 'confirmed',
                'payment_status' => 'paid',
                'stripe_payment_intent_id' => $session->payment_intent
            ]);

            // Create payment record
            Payment::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'amount' => $booking->total_price,
                'currency' => 'usd',
                'stripe_payment_intent_id' => $session->payment_intent,
                'stripe_session_id' => $sessionId,
                'status' => 'completed',
                'payment_method' => 'stripe'
            ]);

            // Send confirmation email (you can implement this)
            // $this->sendBookingConfirmation($booking);

            return view('bookings.success', compact('booking'));

        } catch (\Exception $e) {
            Log::error('Payment success handling failed: ' . $e->getMessage());
            
            return redirect()->route('properties.index')
                           ->with('error', 'There was an issue processing your payment. Please contact support.');
        }
    }

    /**
     * Handle cancelled payment
     */
    public function cancel(Request $request)
    {
        $bookingId = $request->get('booking_id');
        
        if ($bookingId) {
            // Cancel the booking
            $booking = Booking::find($bookingId);
            if ($booking && $booking->status === 'pending') {
                $booking->update(['status' => 'cancelled']);
            }
        }

        return redirect()->route('properties.index')
                       ->with('info', 'Payment was cancelled. Your booking has been removed.');
    }

    /**
     * Handle Stripe webhooks
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload, $sigHeader, $endpointSecret
            );
        } catch (\UnexpectedValueException $e) {
            Log::error('Invalid payload in Stripe webhook');
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Invalid signature in Stripe webhook');
            return response('Invalid signature', 400);
        }

        // Handle the event
        switch ($event['type']) {
            case 'checkout.session.completed':
                $this->handleCheckoutSessionCompleted($event['data']['object']);
                break;
            
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event['data']['object']);
                break;
            
            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event['data']['object']);
                break;
            
            default:
                Log::info('Received unknown event type: ' . $event['type']);
        }

        return response('Webhook handled', 200);
    }

    /**
     * Handle checkout session completed
     */
    private function handleCheckoutSessionCompleted($session)
    {
        $bookingId = $session['metadata']['booking_id'] ?? null;
        
        if ($bookingId) {
            $booking = Booking::find($bookingId);
            if ($booking) {
                $booking->update([
                    'status' => 'confirmed',
                    'payment_status' => 'paid'
                ]);
                
                Log::info("Booking {$bookingId} confirmed via webhook");
            }
        }
    }

    /**
     * Handle payment intent succeeded
     */
    private function handlePaymentIntentSucceeded($paymentIntent)
    {
        // Find booking by payment intent ID
        $booking = Booking::where('stripe_payment_intent_id', $paymentIntent['id'])->first();
        
        if ($booking) {
            $booking->update(['payment_status' => 'paid']);
            Log::info("Payment confirmed for booking {$booking->id}");
        }
    }

    /**
     * Handle payment intent failed
     */
    private function handlePaymentIntentFailed($paymentIntent)
    {
        // Find booking by payment intent ID
        $booking = Booking::where('stripe_payment_intent_id', $paymentIntent['id'])->first();
        
        if ($booking) {
            $booking->update([
                'status' => 'cancelled',
                'payment_status' => 'failed'
            ]);
            Log::info("Payment failed for booking {$booking->id}");
        }
    }

    /**
     * Create refund
     */
    public function createRefund(Request $request)
    {
        try {
            $request->validate([
                'booking_id' => 'required|exists:bookings,id',
                'amount' => 'nullable|numeric|min:0'
            ]);

            $booking = Booking::findOrFail($request->booking_id);
            
            // Check if user owns this booking or is admin
            if ($booking->user_id !== Auth::id() && !Auth::user()->is_admin) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            if (!$booking->stripe_payment_intent_id) {
                return response()->json(['error' => 'No payment found for this booking'], 400);
            }

            $refundAmount = $request->amount ? ($request->amount * 100) : null; // Convert to cents

            $refund = \Stripe\Refund::create([
                'payment_intent' => $booking->stripe_payment_intent_id,
                'amount' => $refundAmount, // If null, refunds full amount
                'reason' => 'requested_by_customer',
                'metadata' => [
                    'booking_id' => $booking->id,
                    'user_id' => Auth::id()
                ]
            ]);

            // Update booking status
            $booking->update([
                'status' => 'refunded',
                'payment_status' => 'refunded'
            ]);

            // Create payment record for refund
            Payment::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'amount' => -($refund->amount / 100), // Negative amount for refund
                'currency' => $refund->currency,
                'stripe_refund_id' => $refund->id,
                'status' => 'completed',
                'payment_method' => 'stripe',
                'type' => 'refund'
            ]);

            return response()->json([
                'success' => true,
                'refund_id' => $refund->id,
                'amount' => $refund->amount / 100,
                'message' => 'Refund processed successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Refund creation failed: ' . $e->getMessage());
            
            return response()->json([
                'error' => 'Unable to process refund. Please contact support.'
            ], 500);
        }
    }
}
