<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>Tax Invoice - {{ $order->order_id }} | {{ $company['name'] ?? 'Bikriworld' }}</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style type="text/css">
        /* Base Resets */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
        body { margin: 0; padding: 0; width: 100% !important; min-width: 100%; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.5; }
        
        /* Interactive Links */
        a { color: #0284c7; text-decoration: none; }
        a:hover { text-decoration: underline; }

        /* Responsive Styles */
        @media only screen and (max-width: 640px) {
            .invoice-card { width: 100% !important; border-radius: 0 !important; }
            .mobile-stack { display: block !important; width: 100% !important; max-width: 100% !important; }
            .mobile-hide { display: none !important; }
            .mobile-pt-15 { padding-top: 15px !important; }
            .mobile-text-left { text-align: left !important; }
            .p-mobile { padding: 18px !important; }
            .table-mobile { display: block !important; overflow-x: auto !important; }
        }

        /* Print Specific Styles */
        @media print {
            body { background-color: #ffffff !important; font-size: 12px; }
            .invoice-card { box-shadow: none !important; border: none !important; width: 100% !important; max-width: 100% !important; }
            .no-print { display: none !important; }
            .print-full-width { width: 100% !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 24px 0; background-color: #f1f5f9;">

    <!-- Wrapper Table -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="padding: 10px 12px;">

                <!-- Preheader / Top Utility Bar -->
                @if(!($isPdfDownload ?? false))
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 680px; margin-bottom: 12px;" class="no-print">
                    <tr>
                        <td align="left" style="font-size: 12px; color: #64748b;">
                            Official E-Commerce Tax Invoice &amp; Order Confirmation
                        </td>
                        <td align="right" style="font-size: 12px; color: #64748b;">
                            @if(Route::has('order.invoice.download'))
                                <a href="{{ route('order.invoice.download', $order->uuid) }}" style="display: inline-block; background-color: #0284c7; color: #ffffff; padding: 5px 12px; border-radius: 5px; font-weight: 600; text-decoration: none; margin-right: 8px;">
                                    &#128190; Save PDF Invoice
                                </a>
                            @endif
                            @if(Route::has('order.invoice'))
                                <a href="{{ route('order.invoice', $order->uuid) }}" target="_blank" style="color: #2563eb; font-weight: 600; text-decoration: none;">View in Browser &rarr;</a>
                            @endif
                        </td>
                    </tr>
                </table>
                @endif

                <!-- Main Invoice Card -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" class="invoice-card" style="max-width: 680px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); border: 1px solid #e2e8f0;">

                    <!-- Brand & Document Title Header -->
                    <tr>
                        <td style="padding: 30px 32px 24px 32px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff;" class="p-mobile">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td valign="top" class="mobile-stack" style="vertical-align: top;">
                                        <!-- Brand Title / Logo -->
                                        <div style="font-size: 26px;font-weight: 800;letter-spacing: -0.5px;color: #ffffff;margin-bottom: 4px;background: #fff;border-radius: 20px;width: auto;display: inline-block;">
                                           <img src="https://bikriworld.com/assets/logo.webp" style="width: 185px;">
                                        </div>
                                        <div style="font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">
                                            Certified E-Commerce Marketplace
                                        </div>
                                    </td>
                                    <td valign="top" align="right" class="mobile-stack mobile-text-left mobile-pt-15" style="vertical-align: top;">
                                        <!-- Document Status & Title -->
                                        <div style="display: inline-block; background-color: #10b981; color: #ffffff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">
                                            &#10003; Payment Confirmed
                                        </div>
                                        <div style="font-size: 20px; font-weight: 700; color: #f8fafc; margin: 0;">
                                            TAX INVOICE
                                        </div>
                                        <div style="font-size: 11px; color: #cbd5e1;">
                                            Original for Recipient
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Invoice & Seller Metadata Grid -->
                    <tr>
                        <td style="padding: 24px 32px; border-bottom: 1px solid #e2e8f0;" class="p-mobile">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <!-- Seller Legal Details -->
                                    <td valign="top" width="50%" class="mobile-stack" style="vertical-align: top; padding-right: 16px;">
                                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">
                                            Sold By / Registered Supplier:
                                        </div>
                                        <div style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 4px;">
                                            {{ $company['legal_name'] ?? 'Bikriworld Technologies Private Limited' }}
                                        </div>
                                        <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                                            {{ $company['address'] }}<br>
                                            <strong>State:</strong> {{ $company['state'] }} (Code: {{ $company['state_code'] }})<br>
                                            <strong>GSTIN:</strong> <span style="font-family: monospace; font-size: 12px; color: #0f172a; font-weight: 600;">{{ $company['gstin'] }}</span><br>
                                            <strong>CIN:</strong> <span style="font-family: monospace; font-size: 12px; color: #0f172a;">{{ $company['cin'] }}</span><br>
                                            <strong>PAN:</strong> <span style="font-family: monospace; font-size: 12px; color: #0f172a;">{{ $company['pan'] }}</span><br>
                                            <strong>Support:</strong> {{ $company['email'] }} | {{ $company['phone'] }}
                                        </div>
                                    </td>

                                    <!-- Invoice Specific Meta Details -->
                                    <td valign="top" width="50%" class="mobile-stack mobile-pt-15" style="vertical-align: top; padding-left: 16px; border-left: 1px solid #f1f5f9;">
                                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">
                                            Invoice Particulars:
                                        </div>
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding-bottom: 4px; width: 42%;">Invoice No:</td>
                                                <td style="font-size: 12px; font-weight: 700; color: #0f172a; padding-bottom: 4px; font-family: monospace;">{{ $invoiceNumber }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding-bottom: 4px;">Invoice Date:</td>
                                                <td style="font-size: 12px; font-weight: 600; color: #0f172a; padding-bottom: 4px;">
                                                    {{ $order->created_at ? $order->created_at->format('d M, Y h:i A') : date('d M, Y h:i A') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding-bottom: 4px;">Order ID:</td>
                                                <td style="font-size: 12px; font-weight: 700; color: #0284c7; padding-bottom: 4px; font-family: monospace;">{{ $order->order_id }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding-bottom: 4px;">Payment Txn:</td>
                                                <td style="font-size: 12px; color: #334155; padding-bottom: 4px; font-family: monospace;">{{ $order->payment_id ?? 'Confirmed' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding-bottom: 4px;">Payment Mode:</td>
                                                <td style="font-size: 12px; font-weight: 600; color: #0f172a; padding-bottom: 4px;">{{ $order->payment_mode ?? 'PayU Online' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding-bottom: 4px;">Place of Supply:</td>
                                                <td style="font-size: 12px; font-weight: 600; color: #0f172a; padding-bottom: 4px;">
                                                    {{ $order->address->state ?? $company['state'] }} (Code: {{ $taxDetails['is_intra_state'] ? '19' : 'Inter-State' }})
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Customer Billing & Shipping Address Section -->
                    <tr>
                        <td style="padding: 20px 32px; background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;" class="p-mobile">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <!-- Billing Details -->
                                    <td valign="top" width="50%" class="mobile-stack" style="vertical-align: top; padding-right: 16px;">
                                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                            Billed To (Customer):
                                        </div>
                                        <div style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 2px;">
                                            {{ $order->address->name ?? $order->user->name ?? 'Valued Customer' }}
                                        </div>
                                        <div style="font-size: 12px; color: #475569; line-height: 1.5;">
                                            <strong>Phone:</strong> {{ $order->address->mobile ?? $order->user->mobile ?? 'N/A' }}<br>
                                            <strong>Email:</strong> {{ $order->user->email ?? $customerEmail ?? 'N/A' }}<br>
                                            <strong>Address:</strong> {{ $order->address->address ?? 'As provided during checkout' }}<br>
                                            {{ $order->address->city ?? '' }}{{ !empty($order->address->state) ? ', ' . $order->address->state : '' }} - {{ $order->address->zipcode ?? '' }}<br>
                                            {{ $order->address->country ?? 'India' }}
                                        </div>
                                    </td>

                                    <!-- Shipping Details -->
                                    <td valign="top" width="50%" class="mobile-stack mobile-pt-15" style="vertical-align: top; padding-left: 16px;">
                                        <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                            Shipped / Delivered To:
                                        </div>
                                        <div style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 2px;">
                                            {{ $order->address->name ?? $order->user->name ?? 'Valued Customer' }}
                                        </div>
                                        <div style="font-size: 12px; color: #475569; line-height: 1.5;">
                                            <strong>Phone:</strong> {{ $order->address->mobile ?? $order->user->mobile ?? 'N/A' }}<br>
                                            <strong>Delivery Address:</strong><br>
                                            {{ $order->address->address ?? 'Standard Delivery Address' }}<br>
                                            {{ $order->address->city ?? '' }}{{ !empty($order->address->state) ? ', ' . $order->address->state : '' }} - {{ $order->address->zipcode ?? '' }}<br>
                                            {{ $order->address->country ?? 'India' }}
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Order Items Table -->
                    <tr>
                        <td style="padding: 24px 32px;" class="p-mobile">
                            <div style="font-size: 13px; font-weight: 700; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">
                                Product &amp; Order Item Details
                            </div>

                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; width: 100%;">
                                <thead>
                                    <tr style="background-color: #f1f5f9; border-bottom: 2px solid #cbd5e1; border-top: 1px solid #e2e8f0;">
                                        <th align="center" style="padding: 10px 8px; font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; width: 35px;">#</th>
                                        <th align="left" style="padding: 10px 8px; font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase;">Description of Goods</th>
                                        <th align="center" style="padding: 10px 8px; font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; width: 70px;">HSN/SAC</th>
                                        <th align="center" style="padding: 10px 8px; font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; width: 45px;">Qty</th>
                                        <th align="right" style="padding: 10px 8px; font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; width: 85px;">Unit Price</th>
                                        <th align="right" style="padding: 10px 8px; font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; width: 95px;">Total (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $index = 1; @endphp
                                    @foreach($order->orderItems as $item)
                                        @php
                                            $itemTotal = (float) ($item->price * $item->quantity);
                                            $variant = $item->variant;
                                            $product = $item->product;
                                        @endphp
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td align="center" valign="top" style="padding: 12px 8px; font-size: 12px; color: #64748b;">
                                                {{ $index++ }}
                                            </td>
                                            <td valign="top" style="padding: 12px 8px;">
                                                <div style="font-size: 13px; font-weight: 600; color: #0f172a; margin-bottom: 3px;">
                                                    {{ $product ? $product->title : 'Product #' . $item->product_id }}
                                                </div>

                                                <!-- Variant Attributes Badge/Details -->
                                                @if($variant && !empty($variant->attributes))
                                                    <div style="font-size: 11px; color: #64748b; margin-bottom: 2px;">
                                                        @if(is_array($variant->attributes))
                                                            @foreach($variant->attributes as $k => $v)
                                                                <span style="display: inline-block; background-color: #f1f5f9; padding: 2px 6px; border-radius: 4px; margin-right: 4px; margin-bottom: 2px; font-size: 10px;">
                                                                    <strong>{{ ucfirst($k) }}:</strong> {{ $v }}
                                                                </span>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                @endif

                                                <div style="font-size: 10px; color: #94a3b8; font-family: monospace;">
                                                    SKU: {{ $variant->sku ?? $product->sku ?? ('SKU-' . $item->product_id) }}
                                                </div>
                                            </td>
                                            <td align="center" valign="top" style="padding: 12px 8px; font-size: 11px; color: #475569; font-family: monospace;">
                                                8517
                                            </td>
                                            <td align="center" valign="top" style="padding: 12px 8px; font-size: 12px; font-weight: 600; color: #0f172a;">
                                                {{ $item->quantity }}
                                            </td>
                                            <td align="right" valign="top" style="padding: 12px 8px; font-size: 12px; color: #334155; font-family: monospace;">
                                                ₹{{ number_format($item->price, 2) }}
                                            </td>
                                            <td align="right" valign="top" style="padding: 12px 8px; font-size: 13px; font-weight: 700; color: #0f172a; font-family: monospace;">
                                                ₹{{ number_format($itemTotal, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <!-- Financial Summary & Tax Breakdown -->
                    <tr>
                        <td style="padding: 0 32px 24px 32px;" class="p-mobile">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <!-- Left Column: Amount in Words & Notes -->
                                    <td valign="top" width="55%" class="mobile-stack" style="vertical-align: top; padding-right: 16px;">
                                        <div style="background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px 14px; margin-bottom: 12px;">
                                            <div style="font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                                Invoice Amount in Words:
                                            </div>
                                            <div style="font-size: 12px; font-weight: 700; color: #0f172a;">
                                                {{ $amountInWords ?? 'Rupees ' . number_format($order->amount) . ' Only' }}
                                            </div>
                                        </div>

                                        <div style="font-size: 11px; color: #64748b; line-height: 1.5;">
                                            &#8226; Prices are inclusive of all applicable GST taxes.<br>
                                            &#8226; Tax is payable on forward charge basis (RCM: No).<br>
                                            &#8226; 7-Day Replacement / Return Guarantee as per policy.
                                        </div>
                                    </td>

                                    <!-- Right Column: Subtotal, Taxes & Grand Total Table -->
                                    <td valign="top" width="45%" class="mobile-stack mobile-pt-15" style="vertical-align: top;">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse;">
                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding: 6px 0;">Items Gross Total:</td>
                                                <td align="right" style="font-size: 12px; font-weight: 600; color: #1e293b; padding: 6px 0; font-family: monospace;">
                                                    ₹{{ number_format($order->amount + ($order->coupon_discount ?? 0), 2) }}
                                                </td>
                                            </tr>

                                            @if(!empty($order->coupon_discount) && $order->coupon_discount > 0)
                                                <tr>
                                                    <td style="font-size: 12px; color: #16a34a; padding: 4px 0;">Coupon Discount:</td>
                                                    <td align="right" style="font-size: 12px; font-weight: 600; color: #16a34a; padding: 4px 0; font-family: monospace;">
                                                        - ₹{{ number_format($order->coupon_discount, 2) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding: 4px 0;">Taxable Base Value:</td>
                                                <td align="right" style="font-size: 12px; color: #475569; padding: 4px 0; font-family: monospace;">
                                                    ₹{{ number_format($taxDetails['taxable_value'] ?? round($order->amount / 1.18, 2), 2) }}
                                                </td>
                                            </tr>

                                            @if(isset($taxDetails['is_intra_state']) && $taxDetails['is_intra_state'])
                                                <tr>
                                                    <td style="font-size: 11px; color: #64748b; padding: 3px 0;">CGST @ 9%:</td>
                                                    <td align="right" style="font-size: 11px; color: #475569; padding: 3px 0; font-family: monospace;">
                                                        ₹{{ number_format($taxDetails['cgst'], 2) }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="font-size: 11px; color: #64748b; padding: 3px 0;">SGST @ 9%:</td>
                                                    <td align="right" style="font-size: 11px; color: #475569; padding: 3px 0; font-family: monospace;">
                                                        ₹{{ number_format($taxDetails['sgst'], 2) }}
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td style="font-size: 11px; color: #64748b; padding: 3px 0;">IGST @ 18%:</td>
                                                    <td align="right" style="font-size: 11px; color: #475569; padding: 3px 0; font-family: monospace;">
                                                        ₹{{ number_format($taxDetails['igst'] ?? 0, 2) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <td style="font-size: 12px; color: #64748b; padding: 4px 0;">Shipping Charges:</td>
                                                <td align="right" style="font-size: 12px; font-weight: 600; color: #16a34a; padding: 4px 0;">
                                                    FREE
                                                </td>
                                            </tr>

                                            <!-- Grand Total Highlight Bar -->
                                            <tr style="border-top: 2px solid #0f172a; border-bottom: 2px solid #0f172a;">
                                                <td style="font-size: 14px; font-weight: 800; color: #0f172a; padding: 10px 0;">
                                                    Grand Total (Paid):
                                                </td>
                                                <td align="right" style="font-size: 17px; font-weight: 800; color: #0284c7; padding: 10px 0; font-family: monospace;">
                                                    ₹{{ number_format($order->amount, 2) }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- E-Commerce Legal Declarations & Signatory Section -->
                    <tr>
                        <td style="padding: 20px 32px; background-color: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;" class="p-mobile">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <!-- Legal Declarations -->
                                    <td valign="top" width="60%" class="mobile-stack" style="vertical-align: top; padding-right: 16px;">
                                        <div style="font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; margin-bottom: 4px;">
                                            Statutory Declarations (E-Commerce Rules):
                                        </div>
                                        <div style="font-size: 11px; color: #64748b; line-height: 1.6;">
                                            1. <strong>Declaration:</strong> We declare that this invoice shows the actual price of the goods described and that all particulars are true and correct.<br>
                                            2. <strong>Consumer Protection Notice:</strong> In compliance with Consumer Protection (E-Commerce) Rules, 2020, our Grievance Redressal Officer is <strong>{{ $company['grievance_officer'] }}</strong> (Email: <a href="mailto:{{ $company['grievance_email'] }}" style="color: #2563eb;">{{ $company['grievance_email'] }}</a>).<br>
                                            3. <strong>Signature Exemption:</strong> This is a computer-generated tax invoice and does not require a physical ink signature under Information Technology Act, 2000.
                                        </div>
                                    </td>

                                    <!-- Authorized Signatory Stamp -->
                                    <td valign="bottom" align="center" width="40%" class="mobile-stack mobile-pt-15" style="vertical-align: bottom; text-align: center;">
                                        <div style="padding: 12px; border: 1px dashed #cbd5e1; border-radius: 8px; display: inline-block; min-width: 170px; background-color: #ffffff;">
                                            <div style="font-size: 10px; color: #94a3b8; margin-bottom: 24px;">Digitally Authenticated by:</div>
                                            <div style="font-size: 12px; font-weight: 800; color: #0f172a; text-transform: uppercase;">
                                                {{ 'Bikriworld' }}
                                            </div>
                                            <div style="font-size: 10px; color: #64748b; font-weight: 600;">
                                                Authorized Signatory
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Call To Action & Footer -->
                    <tr>
                        <td style="padding: 24px 32px; text-align: center;" class="p-mobile">
                            @if(!($isPdfDownload ?? false))
                            <div class="no-print" style="margin-bottom: 20px;">
                                @if(Route::has('order.invoice.download'))
                                    <a href="{{ route('order.invoice.download', $order->uuid) }}" style="display: inline-block; background-color: #0284c7; color: #ffffff; font-size: 13px; font-weight: 700; padding: 12px 24px; border-radius: 8px; text-decoration: none; margin-right: 8px; margin-bottom: 8px; box-shadow: 0 2px 5px rgba(2, 132, 199, 0.3);">
                                        &#128190; Save PDF Invoice
                                    </a>
                                @endif
                                <a href="javascript:window.print()" style="display: inline-block; background-color: #0f172a; color: #ffffff; font-size: 13px; font-weight: 700; padding: 12px 22px; border-radius: 8px; text-decoration: none; margin-right: 8px; margin-bottom: 8px;">
                                    &#128438; Print Invoice
                                </a>
                                <a href="{{ config('app.url', '/') }}" target="_blank" style="display: inline-block; background-color: #f1f5f9; color: #334155; font-size: 13px; font-weight: 600; padding: 12px 20px; border-radius: 8px; text-decoration: none; border: 1px solid #cbd5e1; margin-bottom: 8px;">
                                    Continue Shopping &rarr;
                                </a>
                            </div>
                            @endif

                            <div style="font-size: 11px; color: #94a3b8; line-height: 1.6;">
                                Need help with this order? Contact our support team at <a href="mailto:{{ $company['email'] }}" style="color: #64748b; font-weight: 600;">{{ $company['email'] }}</a> or call <strong>{{ $company['phone'] }}</strong>.<br>
                                &copy; {{ date('Y') }} {{ $company['name'] ?? 'Bikriworld' }}. All rights reserved. Registered Office: {{ $company['address'] }}.
                            </div>
                        </td>
                    </tr>

                </table>
                <!-- /Main Invoice Card -->

            </td>
        </tr>
    </table>

</body>
</html>
