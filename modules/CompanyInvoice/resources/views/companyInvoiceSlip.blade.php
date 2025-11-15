<html>
    <head>
        <meta charset="utf-8">
        <title>Company Invoice</title>
        <link href="{{ asset('images/favicon.ico') }}" rel="icon">
        <link rel="stylesheet" href="{{ asset('assets/css/slips.css') }}">
    </head>

    <body id="txtContent" class="school-invoice">
        <header class="header">
            <span><img alt="" class="logo" src="{{ asset('images/logo-transparent.png') }}"></span>
            <address>
                <p><b>UEST EDTECH PRIVATE LIMITED</b></p>
                <p>126/127, First Floor, Umiya Market, Panchasar, Rajkot, Morbi - 363641, Gujarat, India. Mob : +91 88477
                    37347 </p>
                <p>GSTIN : 24AADCU7452J1Z4</p>
            </address>
        </header>
        <article>
            @php
                $total_amount_excluding_gst = 0;
                $total_cgst = 0;
                $total_sgst = 0;
                $total_gst_amount = 0;
                $grand_total = 0;
                $gst_percent = 18;
                $total_quantity = 0;
                $total_rate = 0;
                $total_discount = 0;
                $total_amount = 0;

                $computed_details = [];

                if (!function_exists('amountInWords')) {
                    function amountInWords($number)
                    {
                        $f = new NumberFormatter('en', NumberFormatter::SPELLOUT);
                        return ucfirst($f->format($number)) . ' Only';
                    }
                }
            @endphp

            @foreach ($data->invoiceDetails as $key => $detail)
                @php
                    $qty = $detail->quantity ?? 0;
                    $rate_with_gst = $detail->rate_with_gst ?? 0;
                    $rate_without_gst = $detail->rate_without_gst ?? 0;
                    $discount = $detail->discount ?? 0;

                    $is_with_gst = !empty($rate_with_gst) && $rate_with_gst > 0;

                    if ($is_with_gst) {
                        $rate_base = $rate_with_gst - ($rate_with_gst * $gst_percent) / 100;
                        $discount_base = $discount - ($discount * $gst_percent) / 100;
                        $amount_before_discount = $rate_with_gst * $qty;
                        $discount_amount = ($amount_before_discount * $discount) / 100;
                        $amount_excluding_gst = $rate_base * $qty - $discount_amount;
                    } else {
                        $rate_base = $rate_without_gst;
                        $discount_base = $discount;
                        $amount_before_discount = $rate_base * $qty;
                        $discount_amount = ($amount_before_discount * $discount_base) / 100;
                        $amount_excluding_gst = $amount_before_discount - $discount_amount;
                    }

                    if ($is_with_gst) {
                        $gst_amount = ($amount_before_discount * $gst_percent) / 100;
                        $cgst = $gst_amount / 2;
                        $sgst = $gst_amount / 2;
                        $amount = $amount_excluding_gst;
                    } else {
                        $gst_amount = ($amount_excluding_gst * $gst_percent) / 100;
                        $cgst = $gst_amount / 2;
                        $sgst = $gst_amount / 2;
                        $amount = $amount_excluding_gst;
                    }

                    $total_quantity += $qty;
                    $total_rate += $rate_base;
                    $total_discount += $discount_base;
                    $total_amount += $amount;
                    $total_cgst += $cgst;
                    $total_sgst += $sgst;
                    $total_gst_amount += $gst_amount;

                    if ($is_with_gst) {
                        $grand_total += $amount_excluding_gst + $cgst + $sgst;
                    } else {
                        $grand_total += $amount_excluding_gst + $cgst + $sgst;
                    }

                    $computed_details[] = [
                        'sr_no' => $key + 1,
                        'description' => $detail->hsn_sac_description ?? '',
                        'hsn_code' => $detail->hsn_sac_code ?? '',
                        'qty' => $qty,
                        'rate_base' => round($rate_base, 2),
                        'discount_base' => $discount_base,
                        'amount' => round($amount, 2),
                    ];
                @endphp
            @endforeach

            <h1><b>Tax Invoice</b></h1>
            <table class="inventory" cellspacing="0" cellpadding="0">
                <tr>
                    <th colspan=2 style="background : #ffffff !important">Invoice No : INVUEST1</th>
                    <th colspan=2 style="background : #ffffff !important">Invoice Date :
                        {{ \Carbon\Carbon::parse($data->invoice_date ?? '')->format('d-m-Y') }}
                    </th>
                </tr>
            </table>
            <table class="inventory" cellspacing="0" cellpadding="0">
                <thead>
                    <tr>
                        <th colspan=2><span>Details of Receiver (Billed to)</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td rowspan=5 colspan=2>
                            <p> Name : {{ $data->company_name ?? '' }} </p>
                            <p> Address : {{ $data->company_address ?? '' }} </p>
                            <p> State : {{ $data->state ?? '' }} </p>
                            <p> GSTIN : {{ $data->gst_no ?? '' }} </p>
                            <p> Pan no : {{ $data->pan_no ?? '' }} </p>
                        </td>
                    </tr>
                </tbody>
            </table>

            <table class="inventory" cellspacing="0" cellpadding="0">
                <thead>
                    <tr>
                        <th><span>Sr No.</span></th>
                        <th colspan=4><span>Description</span></th>
                        <th><span>HSN/SAC Code</span></th>
                        <th><span>Qty</span></th>
                        <th><span>Rate</span></th>
                        <th><span>Discount</span></th>
                        <th><span>Amount</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($computed_details as $item)
                        <tr>
                            <td>{{ $item['sr_no'] }}</td>
                            <td colspan="4">{{ $item['description'] }}</td>
                            <td>{{ $item['hsn_code'] }}</td>
                            <td>{{ $item['qty'] }}</td>
                            <td>{{ number_format($item['rate_base'], 2) }}</td>
                            <td>{{ number_format($item['discount_base'], 2) }}</td>
                            <td>{{ number_format($item['amount'], 2) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td><span></span></td>
                        <td colspan=4><span></span></td>
                        <td><span></span></td>
                        <td><span>{{ $total_quantity }}</span></td>
                        <td><span>{{ number_format($total_rate, 2) }}</span></td>
                        <td><span>{{ number_format($total_discount, 2) }}</span></td>
                        <td><span>{{ number_format($total_amount, 2) }}</span></td>
                    </tr>
                </tbody>
            </table>

            <table class="inventory summary" cellspacing="0" cellpadding="0">
                <thead>
                    <tr>
                        <th colspan="2"><span>Remarks</span></th>
                        <th colspan="2"><span>Summary</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td rowspan="5" colspan="2"></td>
                        <td rowspan="5" colspan="2">
                            <table width="100%" class="summary-gst">
                                <tr>
                                    <th><span>CGST AMOUNT (9%)</span></th>
                                    <td class="text"><span>{{ number_format($total_cgst, 2) }}</span></td>
                                </tr>
                                <tr>
                                    <th><span>SGST AMOUNT (9%)</span></th>
                                    <td class="text"><span>{{ number_format($total_sgst, 2) }}</span></td>
                                </tr>
                                <tr>
                                    <th><span>ROUND OFF</span></th>
                                    <td class="text">
                                        <span>{{ number_format(round($grand_total) - $grand_total, 2) }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>

            <table cellspacing="0" cellpadding="0" style="margin-bottom : 10px">
                <tr>
                    <th><span>Bill Amount In Words</span></th>
                    <td><span>{{ amountInWords(round($grand_total ?? '')) }}</span></td>
                    <th><span>Grand Total</span></th>
                    <td><span>{{ number_format(round($grand_total), 2) }}</span></td>
                </tr>
            </table>

            <table cellspacing="0" cellpadding="0">
                <tr>
                    <th><span>Bank Name</span></th>
                    <td><span>Axis Bank</span></td>
                    <th><span>Branch</span></th>
                    <td><span>Morbi</span></td>
                </tr>
                <tr>
                    <th><span>Ac No</span></th>
                    <td><span>925020009432181</span></td>
                    <th><span>NEFT/IFS Code</span></th>
                    <td><span>UTIB0000662</span></td>
                </tr>
            </table>

            <table class="inventory" cellspacing="0" cellpadding="0" style="margin-top : 10px; height : 130px">
                <thead>
                    <tr>
                        <th colspan=2 style="background : #ffffff !important; font-weight : normal">
                            <p><b>Declaration</b></p>
                            <p>1. The software is provided on a subscription basis only.</p>
                            <p>2. Usage of the software is subject to the agreed terms and conditions.</p>
                            <p>3. No refunds are provided once the invoice is paid.</p>
                            <p>4. "Subject to 'MORBI' Jurisdiction only. E & O.E"</p>
                        </th>
                        <th colspan=2 style="background : #ffffff !important; font-weight : normal">
                            <p><b>For, UEST EDTECH PRIVATE LIMITED</b></p>
                        </th>
                    </tr>
                </thead>
            </table>

        </article>
        <div class="brand">
            <span class="border-right">Email : info.uest.in &nbsp;</span> &nbsp; &nbsp;
            <span>Web : www.uest.in</span>
        </div>
    </body>
</html>
