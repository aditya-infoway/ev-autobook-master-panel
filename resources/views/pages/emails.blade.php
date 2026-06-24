<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Verification</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #f0f2f5 0%, #e3e7eb 100%);
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .card {
            max-width: 420px;
            width: 100%;
            margin: auto;
            background: white;
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, #003399, #4d79ff);
        }
        
        .emoji {
            font-size: 56px;
            margin-bottom: 15px;
            display: block;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .title {
            color: #003399;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .greeting {
            color: #666;
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        
        .otp-container {
            margin: 30px 0;
        }
        
        .otp {
            font-size: 56px;
            font-weight: bold;
            color: #003399;
            letter-spacing: 15px;
            margin: 20px 0;
            padding: 20px;
            background: #f8fafc;
            border-radius: 14px;
            border: 2px dashed #cbd5e1;
            display: inline-block;
            min-width: 280px;
        }
        
        .instruction {
            color: #333;
            font-size: 15px;
            margin: 20px 0;
            line-height: 1.5;
            padding: 0 10px;
        }
        
        .security-note {
            color: #888;
            font-size: 14px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            line-height: 1.6;
        }
        
        .warning {
            color: #cc3300;
            font-weight: bold;
            margin: 5px 0;
        }
        
        .expiry {
            color: #ff6600;
            font-size: 14px;
            font-weight: 600;
            margin-top: 15px;
            padding: 8px 15px;
            background-color: #fff8e6;
            border-radius: 8px;
            display: inline-block;
        }
        
        .brand {
            color: #003399;
            font-weight: bold;
            margin-top: 25px;
            font-size: 16px;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }
        
        .support {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        
        @media (max-width: 480px) {
            .card {
                padding: 30px 25px;
                margin: 15px;
            }
            
            .otp {
                font-size: 42px;
                letter-spacing: 10px;
                min-width: 240px;
                padding: 15px;
            }
            
            .emoji {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="emoji">🔒</div>
        <div class="title">Login Verification</div>
        <div class="greeting">Hi {{ $name ?? 'User' }},</div>
        <div class="greeting">We received a login attempt for your account. Use the verification code below to complete your sign-in:</div>
        
        <div class="otp-container">
            <div class="otp">{{ $otp ?? '123456' }}</div>
        </div>
        
        <div class="instruction">Enter this code on the login page to verify your identity.</div>
        
        <div class="expiry">This code expires in 5 minutes</div>
        
        <div class="security-note">
            <div class="warning">⚠️ Security Alert</div>
            <div>For your security, never share this code with anyone.</div>
            <div>If you didn't request this code, please ignore this email or contact support immediately.</div>
        </div>
        
        <div class="brand">{{ config('app.name') ?? 'YourApp' }}</div>
        <div class="support">Need help? Contact our support team.</div>
    </div>

    <script>
        // Simple OTP auto-select on click
        document.addEventListener('DOMContentLoaded', function() {
            const otpElement = document.querySelector('.otp');
            if (otpElement) {
                otpElement.addEventListener('click', function() {
                    const range = document.createRange();
                    range.selectNodeContents(this);
                    const selection = window.getSelection();
                    selection.removeAllRanges();
                    selection.addRange(range);
                });
            }
            
            // Add subtle animation to OTP
            setTimeout(() => {
                otpElement.style.transform = 'translateY(-5px)';
                otpElement.style.transition = 'transform 0.3s ease';
                setTimeout(() => {
                    otpElement.style.transform = 'translateY(0)';
                }, 300);
            }, 500);
        });
    </script>
</body>
</html>