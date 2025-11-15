<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Application Received</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px;">
        <div style="text-align: center; padding-bottom: 20px; border-bottom: 2px solid #ff914d;">
            <h2 style="color: #ff914d; margin-bottom: 5px;">New Application Received</h2>
        </div>

        <div style="padding: 20px 0;">
            <p style="color: #555; line-height: 1.5; margin-bottom: 15px;">
                Dear Admin,
            </p>
            <p style="color: #555; line-height: 1.5; margin-bottom: 20px;">
                A new application has been submitted for the <strong>{{ $careerData['title'] }}</strong> position.
            </p>

            <h3 style="color: #333; margin-bottom: 15px;">Applicant Details</h3>
            <div style="background-color: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Name:</p>
                    <p style="margin-top: 0; padding: 8px; background-color: white; border-radius: 4px;">
                        {{ $careerData['first_name'] }} {{ $careerData['middle_name'] }} {{ $careerData['last_name'] }}
                    </p>
                </div>
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Email:</p>
                    <p style="margin-top: 0; padding: 8px; background-color: white; border-radius: 4px;">
                        {{ $careerData['email'] }}
                    </p>
                </div>
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Contact Number:</p>
                    <p style="margin-top: 0; padding: 8px; background-color: white; border-radius: 4px;">
                        {{ $careerData['contact_number'] }}
                    </p>
                </div>
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Job Title:</p>
                    <p style="margin-top: 0; padding: 8px; background-color: white; border-radius: 4px;">
                        {{ $careerData['title'] }}
                    </p>
                </div>
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Application Date:</p>
                    <p style="margin-top: 0; padding: 8px; background-color: white; border-radius: 4px;">
                        {{ $careerData['date'] }}
                    </p>
                </div>
                @if (!empty($careerData['address']))
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Address:</p>
                    <p style="margin-top: 0; padding: 8px; background-color: white; border-radius: 4px;">
                        {{ $careerData['address'] }}
                    </p>
                </div>
                @endif
                @if (!empty($careerData['work_experiences']))
                <div style="margin-bottom: 10px;">
                    <p style="font-weight: bold; margin-bottom: 5px;">Work Experience:</p>
                    @foreach ($careerData['work_experiences'] as $exp)
                    <p style="margin-top: 0; padding: 8px; background-color: white; border-radius: 4px; margin-bottom: 8px;">
                        {{ $exp['work_experience'] }} at {{ $exp['previous_company'] }} ({{ $exp['designation'] }}) from {{ $exp['start_duration'] }} to {{ $exp['end_duration'] }}
                    </p>
                    @endforeach
                </div>
                @endif
            </div>

            <p style="color: #555; line-height: 1.5; margin-bottom: 15px;">
                Please review the application in the admin dashboard.
            </p>
            <p style="margin-bottom: 20px;">
                <a href="https://staff.uest.in/login"
                   style="display: inline-block; padding: 12px 24px; background-color: #ff914d; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
                    View Career Portal
                </a>
            </p>
            <p style="color: #555; line-height: 1.5;">
                Regards,<br>Uest.in System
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