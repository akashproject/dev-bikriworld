<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public array $company;
    public array $taxDetails;
    public string $invoiceNumber;
    public string $amountInWords;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;

        // Ensure necessary relationships are loaded if model exists in DB
        if ($this->order->exists) {
            try {
                $this->order->loadMissing([
                    'orderItems.product',
                    'orderItems.variant',
                    'address',
                    'user',
                    'coupon',
                ]);
            } catch (\Throwable $e) {
                // Fallback to currently loaded relations
            }
        }

        // Company legal and operational information (with fallback resilience)
        $siteTitle = '';
        $siteAddress = '';
        $siteEmail = '';
        $siteMobile = '';
        try {
            if (function_exists('get_theme_setting')) {
                $siteTitle = get_theme_setting('web_title');
                $siteAddress = get_theme_setting('address');
                $siteEmail = get_theme_setting('email');
                $siteMobile = get_theme_setting('mobile');
            }
        } catch (\Throwable $e) {
            // Fall back to default corporate details if DB unavailable
        }

        $this->company = [
            'name' => (!empty($siteTitle) && $siteTitle !== 'null') ? $siteTitle : 'Bikriworld',
            'legal_name' => 'Bikriworld Technologies Private Limited',
            'address' => (!empty($siteAddress) && $siteAddress !== 'null') ? $siteAddress : 'Bhattanagar, Liluah, Howrah, West Bengal - 711203',
            'city' => 'Howrah',
            'state' => 'West Bengal',
            'state_code' => '19',
            'country' => 'India',
            'gstin' => config('app.gstin', '19AAACB1234F1Z5'),
            'cin' => config('app.cin', 'U72900WB2023PTC261890'),
            'pan' => 'AAACB1234F',
            'email' => (!empty($siteEmail) && $siteEmail !== 'null') ? $siteEmail : 'service@bikriworld.com',
            'phone' => (!empty($siteMobile) && $siteMobile !== 'null') ? $siteMobile : '+91 7439995068',
            'website' => config('app.url', 'https://bikriworld.com'),
            'grievance_officer' => 'Akash Saha (Grievance Officer)',
            'grievance_email' => (!empty($siteEmail) && $siteEmail !== 'null') ? $siteEmail : 'service@bikriworld.com',
            'grievance_address' => 'Bhattanagar, Liluah, Howrah, West Bengal - 711203',
        ];

        // Format unique Invoice Number
        $year = $order->created_at ? $order->created_at->format('Y') : date('Y');
        $this->invoiceNumber = 'BW-INV-' . $year . '-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);

        // Calculate GST Tax Breakdown (Inclusive 18% GST standard e-commerce electronic goods)
        $totalAmount = (float) $order->amount;
        $customerState = strtolower(trim($order->address->state ?? 'west bengal'));
        $isWestBengal = str_contains($customerState, 'west bengal') || str_contains($customerState, 'wb') || empty($customerState);

        // 18% GST calculation (Base = Total / 1.18)
        $taxableValue = round($totalAmount / 1.18, 2);
        $totalTax = round($totalAmount - $taxableValue, 2);

        if ($isWestBengal) {
            $cgst = round($totalTax / 2, 2);
            $sgst = round($totalTax - $cgst, 2);
            $igst = 0.00;
            $taxType = 'intra_state';
        } else {
            $cgst = 0.00;
            $sgst = 0.00;
            $igst = $totalTax;
            $taxType = 'inter_state';
        }

        $this->taxDetails = [
            'is_intra_state' => $isWestBengal,
            'tax_type' => $taxType,
            'tax_rate_percent' => 18,
            'taxable_value' => $taxableValue,
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => $igst,
            'total_tax' => $totalTax,
        ];

        $this->amountInWords = $this->convertNumberToWords((int) round($totalAmount));
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $companyName = $this->company['name'];
        return new Envelope(
            from: new Address(config('mail.from.address', 'service@bikriworld.com'), $companyName),
            subject: "Tax Invoice & Order Confirmation #{$this->order->order_id} - {$companyName}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
            with: [
                'order' => $this->order,
                'company' => $this->company,
                'taxDetails' => $this->taxDetails,
                'invoiceNumber' => $this->invoiceNumber,
                'amountInWords' => $this->amountInWords,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Helper to convert an amount in Indian Rupees to words.
     */
    public function convertNumberToWords(int $number): string
    {
        if ($number <= 0) {
            return 'Zero Rupees Only';
        }

        $ones = [
            0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
            6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
            11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
        ];

        $tens = [
            2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
            6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety',
        ];

        $crore = floor($number / 10000000);
        $number %= 10000000;
        $lakh = floor($number / 100000);
        $number %= 100000;
        $thousand = floor($number / 1000);
        $number %= 1000;
        $hundred = floor($number / 100);
        $remainder = $number % 100;

        $words = [];

        if ($crore > 0) {
            $words[] = $this->convertTwoDigitGroup((int) $crore, $ones, $tens) . ' Crore';
        }

        if ($lakh > 0) {
            $words[] = $this->convertTwoDigitGroup((int) $lakh, $ones, $tens) . ' Lakh';
        }

        if ($thousand > 0) {
            $words[] = $this->convertTwoDigitGroup((int) $thousand, $ones, $tens) . ' Thousand';
        }

        if ($hundred > 0) {
            $words[] = $ones[(int) $hundred] . ' Hundred';
        }

        if ($remainder > 0) {
            $words[] = $this->convertTwoDigitGroup((int) $remainder, $ones, $tens);
        }

        return 'Rupees ' . implode(' ', array_filter($words)) . ' Only';
    }

    private function convertTwoDigitGroup(int $n, array $ones, array $tens): string
    {
        if ($n < 20) {
            return $ones[$n] ?? '';
        }

        $ten = floor($n / 10);
        $unit = $n % 10;

        return trim(($tens[(int) $ten] ?? '') . ' ' . ($ones[$unit] ?? ''));
    }
}
