<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Log;
use Iyzipay\Model\Address;
use Iyzipay\Model\BasketItem;
use Iyzipay\Model\BasketItemType;
use Iyzipay\Model\Buyer;
use Iyzipay\Model\Cancel;
use Iyzipay\Model\CheckoutForm;
use Iyzipay\Model\CheckoutFormInitialize;
use Iyzipay\Model\Currency;
use Iyzipay\Model\Locale;
use Iyzipay\Model\PaymentGroup;
use Iyzipay\Model\Refund;
use Iyzipay\Options;
use Iyzipay\Request\CreateCancelRequest;
use Iyzipay\Request\CreateCheckoutFormInitializeRequest;
use Iyzipay\Request\CreateRefundRequest;
use Iyzipay\Request\RetrieveCheckoutFormRequest;
use RuntimeException;

/**
 * iyzico Checkout Form integration: opens the hosted payment page, confirms the callback and refunds cancelled orders.
 */
class IyzicoPayment
{
    private const SUCCESS = 'success';

    /**
     * Start a checkout form for the order and return the hosted payment page URL.
     *
     * @throws RuntimeException when iyzico refuses the request or the response signature does not match
     */
    public function initialize(Order $order, string $ip): string
    {
        $order->loadMissing(['user', 'items.product.categories']);

        $request = new CreateCheckoutFormInitializeRequest;
        $request->setLocale($this->locale());
        $request->setConversationId((string) $order->id);
        $request->setPrice($this->amount($order->total));
        $request->setPaidPrice($this->amount($order->total));
        $request->setCurrency(Currency::TL);
        $request->setBasketId((string) $order->id);
        $request->setPaymentGroup(PaymentGroup::PRODUCT);
        $request->setCallbackUrl(route('payments.callback'));
        $request->setBuyer($this->buyer($order, $ip));
        $request->setShippingAddress($this->address($order));
        $request->setBillingAddress($this->address($order));
        $request->setBasketItems($order->items->map(fn (OrderItem $item): BasketItem => $this->basketItem($item))->all());

        $checkoutForm = CheckoutFormInitialize::create($request, $this->options());

        if ($checkoutForm->getStatus() !== self::SUCCESS) {
            Log::warning('iyzico checkout form could not be started.', [
                'order_id' => $order->id,
                'error_code' => $checkoutForm->getErrorCode(),
                'error_message' => $checkoutForm->getErrorMessage(),
            ]);

            throw new RuntimeException((string) $checkoutForm->getErrorMessage());
        }

        if (! $this->hasValidSignature($checkoutForm->getSignature(), [$checkoutForm->getConversationId(), $checkoutForm->getToken()])) {
            throw new RuntimeException('iyzico checkout form signature mismatch.');
        }

        $order->update(['payment_token' => $checkoutForm->getToken()]);

        return $checkoutForm->getPaymentPageUrl();
    }

    /**
     * Ask iyzico for the result of the checkout form and store the payment ids when it was paid in full.
     */
    public function confirm(Order $order, string $token): bool
    {
        $request = new RetrieveCheckoutFormRequest;
        $request->setLocale($this->locale());
        $request->setConversationId((string) $order->id);
        $request->setToken($token);

        $checkoutForm = CheckoutForm::retrieve($request, $this->options());

        $isPaid = $checkoutForm->getStatus() === self::SUCCESS
            && $checkoutForm->getPaymentStatus() === 'SUCCESS'
            && $checkoutForm->getBasketId() === (string) $order->id
            && $this->amount((float) $checkoutForm->getPaidPrice()) === $this->amount($order->total)
            && $this->hasValidSignature($checkoutForm->getSignature(), [
                $checkoutForm->getPaymentStatus(),
                $checkoutForm->getPaymentId(),
                $checkoutForm->getCurrency(),
                $checkoutForm->getBasketId(),
                $checkoutForm->getConversationId(),
                $checkoutForm->getPaidPrice(),
                $checkoutForm->getPrice(),
                $checkoutForm->getToken(),
            ]);

        if (! $isPaid) {
            Log::warning('iyzico payment was not confirmed.', [
                'order_id' => $order->id,
                'status' => $checkoutForm->getStatus(),
                'payment_status' => $checkoutForm->getPaymentStatus(),
                'error_message' => $checkoutForm->getErrorMessage(),
            ]);

            return false;
        }

        $order->update([
            'payment_id' => $checkoutForm->getPaymentId(),
            'paid_at' => now(),
        ]);

        foreach ($checkoutForm->getPaymentItems() ?? [] as $paymentItem) {
            $order->items()
                ->whereKey((int) $paymentItem->getItemId())
                ->update(['payment_transaction_id' => $paymentItem->getPaymentTransactionId()]);
        }

        return true;
    }

    /**
     * Give the money of a paid order back. A same-day payment is cancelled in full, an older one is refunded line by line.
     */
    public function refund(Order $order, ?string $ip): bool
    {
        if ($order->payment_id === null) {
            return true;
        }

        $cancelRequest = new CreateCancelRequest;
        $cancelRequest->setLocale($this->locale());
        $cancelRequest->setConversationId((string) $order->id);
        $cancelRequest->setPaymentId($order->payment_id);
        $cancelRequest->setIp((string) $ip);

        if (Cancel::create($cancelRequest, $this->options())->getStatus() === self::SUCCESS) {
            return true;
        }

        foreach ($order->items()->whereNotNull('payment_transaction_id')->get() as $item) {
            $refundRequest = new CreateRefundRequest;
            $refundRequest->setLocale($this->locale());
            $refundRequest->setConversationId((string) $order->id);
            $refundRequest->setPaymentTransactionId($item->payment_transaction_id);
            $refundRequest->setPrice($this->amount($item->lineTotal()));
            $refundRequest->setCurrency(Currency::TL);
            $refundRequest->setIp((string) $ip);

            $refund = Refund::create($refundRequest, $this->options());

            if ($refund->getStatus() !== self::SUCCESS) {
                Log::error('iyzico refund failed.', [
                    'order_id' => $order->id,
                    'order_item_id' => $item->id,
                    'error_message' => $refund->getErrorMessage(),
                ]);

                return false;
            }
        }

        return true;
    }

    private function options(): Options
    {
        $options = new Options;
        $options->setApiKey((string) config('services.iyzico.api_key'));
        $options->setSecretKey((string) config('services.iyzico.secret_key'));
        $options->setBaseUrl((string) config('services.iyzico.base_url'));

        return $options;
    }

    private function locale(): string
    {
        return app()->getLocale() === 'en' ? Locale::EN : Locale::TR;
    }

    private function amount(float|string $amount): string
    {
        return number_format((float) $amount, 2, '.', '');
    }

    /**
     * @param  list<mixed>  $values
     */
    private function hasValidSignature(?string $signature, array $values): bool
    {
        $expected = bin2hex(hash_hmac('sha256', implode(':', $values), (string) config('services.iyzico.secret_key'), true));

        return $signature !== null && hash_equals($expected, $signature);
    }

    private function buyer(Order $order, string $ip): Buyer
    {
        $user = $order->user;

        $buyer = new Buyer;
        $buyer->setId((string) $user->id);
        $buyer->setName($user->first_name);
        $buyer->setSurname($user->last_name);
        $buyer->setEmail($user->email);
        $buyer->setGsmNumber($order->address_phone);
        // TC kimlik no toplanmadığı için iyzico'nun kabul ettiği varsayılan değer gönderilir
        $buyer->setIdentityNumber((string) config('services.iyzico.identity_number'));
        $buyer->setRegistrationAddress($order->address_line);
        $buyer->setRegistrationDate($user->created_at->format('Y-m-d H:i:s'));
        $buyer->setIp($ip);
        $buyer->setCity($order->address_city);
        $buyer->setCountry('Turkey');

        return $buyer;
    }

    private function address(Order $order): Address
    {
        $address = new Address;
        $address->setContactName($order->user->first_name.' '.$order->user->last_name);
        $address->setCity($order->address_city);
        $address->setCountry('Turkey');
        $address->setAddress($order->address_line.' '.$order->address_district);

        return $address;
    }

    private function basketItem(OrderItem $item): BasketItem
    {
        $basketItem = new BasketItem;
        $basketItem->setId((string) $item->id);
        $basketItem->setName($item->product_name);
        $basketItem->setCategory1($item->product?->categories->first()?->name ?? trans('General'));
        $basketItem->setItemType(BasketItemType::PHYSICAL);
        $basketItem->setPrice($this->amount($item->lineTotal()));

        return $basketItem;
    }
}
