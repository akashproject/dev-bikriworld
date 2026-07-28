<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to PayU Payment Gateway...</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .redirect-card {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
            max-width: 480px;
            width: 90%;
        }
        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid #0f172a;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        h3 {
            color: #0f172a;
            margin-bottom: 10px;
            font-size: 20px;
        }
        p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .btn-submit {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="redirect-card">
        <div class="spinner"></div>
        <h3>Redirecting to PayU Gateway</h3>
        <p>Please wait while we transfer you securely to complete your payment. Do not refresh or close this page.</p>

        <form id="payuForm" method="POST" action="{{ $payData['action_url'] }}">
            <input type="hidden" name="key" value="{{ $payData['key'] }}" />
            <input type="hidden" name="txnid" value="{{ $payData['txnid'] }}" />
            <input type="hidden" name="amount" value="{{ $payData['amount'] }}" />
            <input type="hidden" name="productinfo" value="{{ $payData['productinfo'] }}" />
            <input type="hidden" name="firstname" value="{{ $payData['firstname'] }}" />
            <input type="hidden" name="email" value="{{ $payData['email'] }}" />
            <input type="hidden" name="phone" value="{{ $payData['phone'] }}" />
            <input type="hidden" name="surl" value="{{ $payData['surl'] }}" />
            <input type="hidden" name="furl" value="{{ $payData['furl'] }}" />
            <input type="hidden" name="hash" value="{{ $payData['hash'] }}" />
            <input type="hidden" name="service_provider" value="{{ $payData['service_provider'] }}" />
            <input type="hidden" name="udf1" value="{{ $payData['udf1'] ?? '' }}" />
            <input type="hidden" name="udf2" value="{{ $payData['udf2'] ?? '' }}" />
            <input type="hidden" name="udf3" value="{{ $payData['udf3'] ?? '' }}" />
            <input type="hidden" name="udf4" value="{{ $payData['udf4'] ?? '' }}" />
            <input type="hidden" name="udf5" value="{{ $payData['udf5'] ?? '' }}" />

            <noscript>
                <button type="submit" class="btn-submit">Click here if not redirected automatically</button>
            </noscript>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('payuForm').submit();
        });
    </script>
</body>
</html>
