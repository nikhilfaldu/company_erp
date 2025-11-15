<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ranndass Enquiry Follow-Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #ff7700;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .content {
            padding: 20px;
            color: #333333;
        }

        .content h2 {
            font-size: 20px;
            margin-top: 0;
        }

        .content p {
            font-size: 16px;
            line-height: 1.5;
        }

        .details {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .details p {
            margin: 5px 0;
        }

        .footer {
            background-color: #ff7700;
            color: #ffffff;
            text-align: center;
            padding: 10px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #000000;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 15px;
        }

        .btn:hover {
            background-color: #5d5d5d;
            color: #ffffff !important;
        }

        a.btn:visited,
        a.btn:link {
            color: #ffffff !important;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Ranndass Enquiry Follow-Up</h1>
        </div>
        <div class="content">
            <h2>Hello {{ $enquiry->first_name }} {{ $enquiry->last_name }},</h2>
            <p>Thank you for reaching out to us with your enquiry. We're excited to assist you with your request
                regarding <strong>{{ $enquiry->school_name }}</strong>.</p>

            <div class="details">
                <h3>Your Enquiry Details:</h3>
                <p><strong>Email:</strong> {{ $enquiry->email }}</p>
                <p><strong>Phone:</strong> {{ $enquiry->phone }}</p>
                <p><strong>School Name:</strong> {{ $enquiry->school_name }}</p>
                <p><strong>Student Strength:</strong> {{ $enquiry->students_strength }}</p>
                <p><strong>City:</strong> {{ $enquiry->city }}</p>
                <p><strong>Message:</strong> {{ $enquiry->about }}</p>
            </div>

            <p>We will get back to you shortly with more information. In the meantime, feel free to contact us if you
                have any additional questions.</p>

            <a href="mailto:info@uest.in" class="btn">Contact Us</a>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }}Uest edTech All rights reserved.</p>
        </div>
    </div>
</body>
</html>
