<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome to DokanHub - Your Account is Approved!</title>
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
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .header .checkmark {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
        }

        .header .checkmark svg {
            width: 40px;
            height: 40px;
            fill: none;
            stroke: #10B981;
            stroke-width: 3;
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

        .content {
            padding: 40px 30px;
        }

        .badge {
            display: inline-block;
            background-color: #D1FAE5;
            color: #065F46;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .message-box {
            margin: 20px 0;
            padding: 20px;
            background-color: #F0FDF4;
            border-left: 4px solid #10B981;
            border-radius: 8px;
        }

        .message-box p {
            color: #065F46;
            font-size: 15px;
            line-height: 1.6;
        }

        .credentials-box {
            background: linear-gradient(135deg, #1F2937 0%, #111827 100%);
            border-radius: 12px;
            padding: 30px;
            margin: 25px 0;
            position: relative;
            overflow: hidden;
        }

        .credentials-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 50%;
        }

        .credentials-box .label {
            color: #9CA3AF;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            display: block;
            margin-bottom: 5px;
        }

        .credentials-box .value {
            color: white;
            font-size: 20px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
            margin-bottom: 15px;
            display: inline-block;
            letter-spacing: 1px;
        }

        .credentials-box .divider {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 20px 0;
        }

        .info-section {
            background-color: #F9FAFB;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }

        .info-title {
            font-size: 16px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-row {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #E5E7EB;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            width: 130px;
            font-weight: 500;
            color: #6B7280;
            font-size: 14px;
        }

        .info-value {
            flex: 1;
            color: #1F2937;
            font-size: 14px;
            font-weight: 500;
        }

        .security-alert {
            background-color: #FEF2F2;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            border: 1px solid #FCA5A5;
        }

        .security-alert p {
            color: #991B1B;
            font-size: 13px;
            margin: 0;
        }

        .button-group {
            margin: 30px 0;
            text-align: center;
        }

        .btn-primary {
            display: inline-block;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            text-decoration: none;
            padding: 14px 35px;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: inline-block;
            background-color: white;
            color: #4F46E5;
            text-decoration: none;
            padding: 14px 35px;
            border-radius: 8px;
            font-weight: 600;
            border: 2px solid #4F46E5;
            margin-top: 10px;
            transition: transform 0.2s;
        }

        .btn-secondary:hover {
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
            color: #10B981;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .container {
                border-radius: 0;
            }

            .content {
                padding: 25px 20px;
            }

            .credentials-box .value {
                font-size: 16px;
                display: block;
                word-break: break-all;
            }

            .info-row {
                flex-direction: column;
            }

            .info-label {
                width: 100%;
                margin-bottom: 3px;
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
            <div class="checkmark">
                <svg viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12" />
                </svg>
            </div>
            <h1>🎉 Welcome to DokanHub!</h1>
            <p>Your account has been approved successfully</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div style="text-align: center;">
                <span class="badge">✅ APPROVED</span>
            </div>

            <div class="message-box">
                <p>
                    <strong>Dear {{ $data['name'] }},</strong><br><br>
                    We are pleased to inform you that your Dokan registration request has been <strong>approved</strong>!
                    You can now start selling your products on DokanHub marketplace.
                </p>
            </div>

            <!-- Credentials Box -->
            <div class="credentials-box">
                <h3 style="color: white; font-size: 18px; margin-bottom: 20px; text-align: center;">
                    🔐 Your Login Credentials
                </h3>

                <div>
                    <span class="label">📧 Email Address</span>
                    <div class="value">{{ $data['email'] }}</div>
                </div>

                <div>
                    <span class="label">🔑 Temporary Password</span>
                    <div class="value" style="font-size: 24px; letter-spacing: 2px;">
                        {{ $password ?? 'N/A' }}
                    </div>
                    <p style="color: #9CA3AF; font-size: 12px; margin-top: 5px;">
                        <strong>Note:</strong> This is a system-generated temporary password.
                    </p>
                </div>

                <div class="divider"></div>

                <div style="text-align: center;">
                    <p style="color: #9CA3AF; font-size: 13px; margin-bottom: 15px;">
                        ⚠️ For security reasons, we recommend changing your password after your first login.
                    </p>
                </div>
            </div>

            <!-- Business Details -->
            <div class="info-section">
                <div class="info-title">
                    <span>🏪</span> Your Business Details
                </div>

                <div class="info-row">
                    <div class="info-label">Dokan Name:</div>
                    <div class="info-value">{{ $data['name'] }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Company Name:</div>
                    <div class="info-value">{{ $data['company_name'] }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Registration No:</div>
                    <div class="info-value">{{ $data['reg_no'] }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Contact No:</div>
                    <div class="info-value">{{ $data['contact_no'] }}</div>
                </div>

                <div class="info-row">
                    <div class="info-label">Status:</div>
                    <div class="info-value">
                        <span style="color: #059669; font-weight: 600;">✅ Active</span>
                    </div>
                </div>
            </div>

            <!-- Next Steps -->
            <div style="background-color: #EFF6FF; border-radius: 8px; padding: 20px; margin: 25px 0;">
                <h4 style="color: #1E3A8A; font-size: 16px; margin-bottom: 10px;">
                    📋 Next Steps
                </h4>
                <ul style="margin-left: 20px; color: #1E3A8A; font-size: 14px; line-height: 1.8;">
                    <li><strong>Login</strong> to your Dokan dashboard using the credentials above</li>
                    <li><strong>Change</strong> your temporary password for security</li>
                    <li><strong>Complete</strong> your profile and store settings</li>
                    <li><strong>Start adding</strong> your products with variants, prices, and quantities</li>
                    <li><strong>Manage</strong> orders and grow your business</li>
                </ul>
            </div>

            <div class="security-alert">
                <p>
                    <strong>🔒 Security Alert:</strong>
                    This email contains sensitive login credentials. Please do not share this email with anyone.
                    If you did not request this approval, please contact us immediately.
                </p>
            </div>

            <div class="button-group">
                <a href="{{ url('/dokan/login') }}" class="btn-primary">
                    🔑 Login to Your Dashboard
                </a>
                <br>
                <a href="{{ url('/') }}" class="btn-secondary">
                    🏠 Visit DokanHub
                </a>
            </div>

            <div style="background-color: #FEF3C7; border-radius: 8px; padding: 15px; margin-top: 20px; border: 1px solid #F59E0B;">
                <p style="color: #92400E; font-size: 13px; margin: 0;">
                    <strong>💡 Tip:</strong> Keep your login credentials safe. You can change your password anytime
                    from your account settings after logging in.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                This is an automated notification from DokanHub marketplace system.
            </p>
            <p>
                Need help or have questions? Contact our support team at
                <a href="mailto:support@dokanhub.com">support@dokanhub.com</a>
            </p>
            <p style="margin-top: 20px;">
                &copy; {{ date('Y') }} DokanHub. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
