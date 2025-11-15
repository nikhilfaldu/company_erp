<html>

<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <link href="{{ asset('images/favicon.ico') }}" rel="icon">
    <link rel="stylesheet" href="{{ asset('assets/css/slips.css') }}">
</head>

<body id="txtContent" class="school-invoice">
    <header class="header">
        <span><img alt="" class="logo" src="{{ asset('images/logo-transparent.png') }}"></span>
        <address>
            <p><b>UEST EDTECH PRIVATE LIMITED</b></p>
            <p>126/127, First Floor, Umiya Market, Panchasar, Rajkot, Morbi - 363641, Gujarat, India. Mob : +91 96 877 877 88 </p>
            <p>GSTIN : 24AADCU7452J1Z4</p>
        </address>
    </header>
    <article>
        @php
            $student_qty = $data->student_qty ?? 0;
            $rate_without_gst = $data->rate - ($data->rate * 0.18) ?? 0;
            $discount_without_gst = $data->discount - ($data->discount * 0.18) ?? 0;
            $rate = $data->rate ?? 0;
            $discount_value = $data->discount ?? 0;
            $gst_percent = 18;
            $gst_percent = 18;

            $rate_after_discount = $rate - $discount_value;

            $basic_amount = $rate_after_discount * $student_qty;

            $gst_amount = ($basic_amount * $gst_percent) / 100;
            $cgst = $gst_amount / 2;
            $sgst = $gst_amount / 2;

            $amount_excluding_gst = $basic_amount - $gst_amount;

            $grand_total = $basic_amount;

            if (!function_exists('amountInWords')) {
            function amountInWords($number) {
                $f = new NumberFormatter("en", NumberFormatter::SPELLOUT);
                return ucfirst($f->format($number)) . ' Only';
            }
        }
        @endphp
        <h1><b>Tax Invoice</b></h1>
        <table class="inventory" cellspacing="0" cellpadding="0">
            <tr>
                <th colspan=2 style="background : #ffffff !important">Invoice No : 2025-26/Invoice/0002</th>
                <th colspan=2 style="background : #ffffff !important">Invoice Date : {{ \Carbon\Carbon::parse($data->invoice_date ?? '')->format('d-m-Y') }}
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
                        <p>Name : Nalanda School </p>
                        <p> Address : Rajkot - Morbi Hwy, Near Ajanta Quartz, Virpar, Morbi </p>
                        <p> State : Gujarat</p>
                        <p> GSTIN : </p>
                        <p> Pan no : </p>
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
                    <th><span>Rate</span></th>
                    <th><span>Discount</span></th>
                    <th><span>Amount</span></th>
                </tr>
            </thead>
            <tbody>
                <tr style="height : 150px">

                    <td><span>1</span></td>
                    <td colspan=4><span>Sponsorship services and brand promotion services</span></td>
                    <td><span>998398</span></td>
                    <td><span>24,600.00</span></td>
                    <td><span>{{ number_format($discount_without_gst, 2) }}</span></td>
                    <td><span>{{ number_format($amount_excluding_gst, 2) }}</span></td>
                </tr>
                <tr>

                    <td><span></span></td>
                    <td colspan=4><span></span></td>
                    <td><span></span></td>
                    <td><span>24,600.00</span></td>
                    <td><span>{{ number_format($discount_without_gst, 2) }}</span></td>
                    <td><span>{{ number_format($amount_excluding_gst, 2) }}</span></td>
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
                    <td rowspan="5" colspan="2">
                    </td>
                    <td rowspan="5" colspan="2">
                        <table width="100%" class="summary-gst">
                            <tr>
                                <th><span>CGST AMOUNT (9%)</span></th>
                                <td class="text"><span>{{ number_format($cgst, 2) }}</span></td>
                            </tr>
                            <tr>
                                <th><span>SGST AMOUNT (9%)</span></th>
                                <td class="text"><span>{{ number_format($sgst, 2) }}</span></td>
                            </tr>
                            <tr>
                                <th><span>ROUND OFF</span></th>
                                <td class="text"><span>{{ number_format(round($grand_total) - $grand_total, 2) }}</span></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>

        <table cellspacing="0" cellpadding="0" style="margin-bottom : 10px">
            <tr>
                <th><span>Bill Amount In Words</span></th>
                <td><span>{{ amountInWords(round($grand_total)) }}</span></td>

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

        <table class="inventory" cellspacing="0" cellpadding="0" style="margin-top : 10px;  height : 130px">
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
        <span class="border-right">Email : info.uest.in &nbsp;</span> &nbsp;  &nbsp;
        <span>Web : www.uest.in</span>
    </div>
</body>

</html>
