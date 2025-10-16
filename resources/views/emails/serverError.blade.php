<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background-color: #dc3545;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .content {
            padding: 30px;
        }

        .error-box {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-section {
            margin-bottom: 25px;
        }

        .info-section h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 18px;
            border-bottom: 2px solid #dc3545;
            padding-bottom: 5px;
        }

        .info-item {
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            min-width: 150px;
        }

        .info-value {
            color: #333;
        }

        .code-block {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 15px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            color: #6c757d;
            font-size: 12px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }

        .badge-error {
            background-color: #dc3545;
            color: #ffffff;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🚨 Server Error Alert</h1>
            <p style="margin: 10px 0 0 0;">{{ config('app.name') }}</p>
        </div>

        <div class="content">
            <div class="error-box">
                <strong>⚠️ Critical Error Detected!</strong><br>
                A server error (HTTP {{ $statusCode }}) has occurred and requires immediate attention.
            </div>

            <div class="info-section">
                <h3>Error Details</h3>
                <div class="info-item">
                    <span class="info-label">Status Code:</span>
                    <span class="badge badge-error">{{ $statusCode }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Exception Type:</span>
                    <span class="info-value">{{ $exceptionClass }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Message:</span>
                    <span class="info-value">{{ $exceptionMessage ?: 'No message provided' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">File:</span>
                    <span class="info-value">{{ $exceptionFile }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Line:</span>
                    <span class="info-value">{{ $exceptionLine }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Occurred At:</span>
                    <span class="info-value">{{ $occurredAt }}</span>
                </div>
            </div>

            <div class="info-section">
                <h3>Request Information</h3>
                <div class="info-item">
                    <span class="info-label">Method:</span>
                    <span class="info-value">{{ $requestData['method'] ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">URL:</span>
                    <span class="info-value">{{ $requestData['url'] ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">IP Address:</span>
                    <span class="info-value">{{ $requestData['ip'] ?? 'N/A' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">User Agent:</span>
                    <span class="info-value">{{ $requestData['user_agent'] ?? 'N/A' }}</span>
                </div>
                @if (isset($requestData['user_id']))
                    <div class="info-item">
                        <span class="info-label">User ID:</span>
                        <span class="info-value">{{ $requestData['user_id'] }}</span>
                    </div>
                @endif
            </div>

            @if (!empty($requestData['input']))
                <div class="info-section">
                    <h3>Request Input</h3>
                    <div class="code-block">
                        {{ json_encode($requestData['input'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</div>
                </div>
            @endif

            <div class="info-section">
                <h3>Stack Trace</h3>
                <div class="code-block">{{ $stackTrace }}</div>
            </div>
        </div>

        <div class="footer">
            <p>This is an automated notification from {{ config('app.name') }}</p>
            <p>Please investigate and resolve this issue as soon as possible.</p>
        </div>
    </div>
</body>

</html>
