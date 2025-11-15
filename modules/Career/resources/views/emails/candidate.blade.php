<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Confirmation</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 2px solid #ff914d;">
            <h2 style="color: #ff914d; margin-bottom: 5px;">Application Confirmation</h2>
        </div>

        <div style="padding: 20px 0;">
            <p style="color: #555; line-height: 1.5; margin-bottom: 15px;">
                Dear {{ $careerData['first_name'] }} {{ $careerData['last_name'] }},
            </p>
            <p style="color: #555; line-height: 1.5; margin-bottom: 20px;">
                Thank you for applying for the <strong>{{ $careerData['title'] }}</strong> position at Uest.in. We have received your application and will review it shortly.
            </p>

            <p style="color: #555; line-height: 1.5;">
                We will contact you if your application progresses to the next stage.
            </p>
            <p style="color: #555; line-height: 1.5;">
                Best regards,<br>Uest.in HR Team
            </p>
        </div>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; color: #666; font-size: 12px;">
            <p>This is an automated notification from Uest.in</p>
            <p>© {{ date('Y') }} Uest.in - Your Gateway to Educational Excellence</p>
            <div style="margin-top: 10px;">
                <a href="https://www.uest.in/" style="color: #ff914d; text-decoration: none; margin: 0 5px;">Website</a> |
                <a href="https://www.uest.in/support" style="color: #ff914d; text-decoration: none; margin: 0 5px;">Support</a>
            </div>
            <p style="margin-top: 15px; font-size: 11px;">If you have any questions, please don't hesitate to contact our support team.</p>
        </div>
    </div>
</body>
</html>