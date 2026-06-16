<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>New Dokan Registration Request</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f3f4f6;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%);
            padding: 40px 30px;
            text-align: center;
        }

        .header h1 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
        }

        .logo {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
        }

        .content {
            padding: 40px 30px;
        }

        .badge {
            display: inline-block;
            background-color: #FEF3C7;
            color: #D97706;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .info-section {
            background-color: #F9FAFB;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .info-title {
            font-size: 18px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #E5E7EB;
        }

        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #E5E7EB;
        }

        .info-label {
            width: 140px;
            font-weight: 600;
            color: #4B5563;
            font-size: 14px;
        }

        .info-value {
            flex: 1;
            color: #1F2937;
            font-size: 14px;
        }

        .status-badge {
            display: inline-block;
            background-color: #FEF3C7;
            color: #D97706;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .button-group {
            margin: 30px 0;
            text-align: center;
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #4F46E5 0%, #4338CA 100%);
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            margin: 0 10px 10px 0;
            transition: transform 0.2s;
        }

        .btn-secondary {
            display: inline-block;
            background-color: white;
            color: #4F46E5;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            border: 2px solid #4F46E5;
            transition: transform 0.2s;
        }

        .btn-primary:hover, .btn-secondary:hover {
            transform: translateY(-2px);
        }

        .footer {
            background-color: #F9FAFB;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #E5E7EB;
        }

        .footer p {
            color: #6B7280;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .footer a {
            color: #4F46E5;
            text-decoration: none;
        }

        .divider {
            height: 4px;
            background: linear-gradient(90deg, #4F46E5, #10B981, #F59E0B);
            margin: 20px 0;
        }

        @media (max-width: 600px) {
            .container {
                border-radius: 0;
            }

            .content {
                padding: 25px 20px;
            }

            .info-row {
                flex-direction: column;
            }

            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }

            .btn-primary, .btn-secondary {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 21V5C19 3.9 18.1 3 17 3H7C5.9 3 5 3.9 5 5V21M19 21H5M19 21H21M5 21H3M9 7H7M9 11H7M15 7H13M15 11H13M9 21V15C9 14.45 9.45 14 10 14H14C14.55 14 15 14.45 15 15V21M9 21H15" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <h1>New Dokan Registration Request</h1>
            <p>A new seller wants to join your marketplace</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div style="text-align: center; margin-bottom: 20px;">
                <span class="badge">📋 PENDING REVIEW</span>
            </div>

            <div class="info-section">
                <div class="info-title">
                    📊 Dokan Details
                </div>

                <div class="info-row">
                    <div class="info-label">Dokan Name:</div>
                    <div class="info-value"><strong>{{ $dokan->name }}</strong></div>
                </div>

                <div class="info-row">
                    <div class="info-label">Company Name:</div>
                    <div class="info-value">{{ $dokan->company_name }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Email Address:</div>
                    <div class="info-value">
                        <a href="mailto:{{ $dokan->email }}" style="color: #4F46E5; text-decoration: none;">
                            {{ $dokan->email }}
                        </a>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Contact Number:</div>
                    <div class="info-value">{{ $dokan->contact_no }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Registration No:</div>
                    <div class="info-value">{{ $dokan->reg_no }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">
                        <span class="status-badge">⏳ Pending</span>
                    </div>
                </div>

                @if($dokan->logo)
                <div class="info-row">
                    <div class="info-label">Logo:</div>
                    <div class="info-value">
                        <a href="{{ asset('storage/' . $dokan->logo) }}" target="_blank" style="color: #4F46E5;">
                            View Logo →
                        </a>
                    </div>
                </div>
                @endif

                <div class="info-row">
                    <div class="info-label">Request Date:</div>
                    <div class="info-value">{{ $dokan->created_at->format('F j, Y \a\t g:i A') }}</div>
                </div>
            </div>

            <div class="divider"></div>

            <div class="info-section" style="background-color: #EFF6FF;">
                <div class="info-title" style="border-bottom-color: #BFDBFE;">
                    🔍 Action Required
                </div>
                <p style="color: #1E3A8A; font-size: 14px; line-height: 1.6;">
                    A new dokan has submitted a registration request. Please review their details and take appropriate action.
                </p>
                <ul style="margin-top: 15px; margin-left: 20px; color: #1E3A8A; font-size: 14px;">
                    <li>Verify the company registration number</li>
                    <li>Check the provided contact information</li>
                    <li>Review the company logo</li>
                    <li>Approve or reject the request based on your verification</li>
                </ul>
            </div>

            {{-- <div class="button-group">
                <a href="{{ route('admin.dokan.show', $dokan->id) }}" class="btn-primary">
                    📋 View & Review Request
                </a>
                <a href="{{ route('admin.dokan.approve', $dokan->id) }}" class="btn-secondary">
                    ✅ Quick Approve
                </a>
            </div> --}}

            <div style="background-color: #FEF2F2; border-left: 4px solid #EF4444; padding: 15px; border-radius: 8px;">
                <p style="color: #991B1B; font-size: 13px; margin: 0;">
                    <strong>⚠️ Note:</strong> After approval, the dokan will receive login credentials via email. Make sure to verify all details before approving.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated notification from your DokanHub marketplace system.</p>
            <p>
                Need help? Contact
                <a href="mailto:support@dokanhub.com">support@dokanhub.com</a>
            </p>
            <p style="margin-top: 20px;">
                &copy; {{ date('Y') }} DokanHub. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
