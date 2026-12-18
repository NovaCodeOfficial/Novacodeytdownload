<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Downloader</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #222;
        }

        nav {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #e63946;
        }

        .container {
            max-width: 850px;
            margin: 100px auto;
            padding: 20px;
            text-align: center;
        }

        h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        p {
            color: #777;
            margin-bottom: 30px;
        }

        .download-box {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px #00000010;
        }

        input {
            width: 75%;
            padding: 17px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        button {
            padding: 17px 25px;
            border: none;
            background: #e63946;
            color: white;
            border-radius: 8px;
        }

        .result-box {
            margin-top: 25px;
            padding: 20px;
            border-radius: 10px;
            background: #f9fafc;
            border: 1px solid #e5e7eb;
            text-align: left;
        }

        .result-box h2 {
            font-size: 20px;
            margin-bottom: 12px;
        }

        .result-box p {
            margin-bottom: 8px;
            color: #444;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #999;
        }

        @media(max-width: 600px) {
            input, button {
                width: 100%;
                margin-bottom: 12px;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">NOVACode</div>
    <div>Home</div>
</nav>

<div class="container">

    <h1>Online Media Downloader</h1>

    <p>Download your favorite media easily.</p>

    <div class="download-box">

        <form action="{{ route('download.analyze') }}" method="POST">
            @csrf

            <input
                type="url"
                name="url"
                placeholder="Paste URL here..."
                required
            >

            <button type="submit">Analyze</button>
        </form>

        @if(session('analysis'))
            @php
                $result = session('analysis');
            @endphp

            <div class="result-box">
                <h2>Analysis Result</h2>

                @if($result['success'])
                    <p> Status: Successfully analyzed</p>
                    <p>URL: {{ $result['url'] }}</p>
                    <p>Domain: {{ $result['host'] }}</p>
                    <p>Protocol: {{ $result['scheme'] }}</p>
                    <p>Path: {{ $result['path'] }}</p>
                @else
                    <p>{{ $result['message'] }}</p>
                @endif
            </div>
        @endif

        @if($errors->any())
            <p style="color:red; margin-top: 15px; margin-bottom: 0;">
                {{ $errors->first() }}
            </p>
        @endif

        @if(session('success'))
            <p style="color:green; margin-top: 15px; margin-bottom: 0;">
                {{ session('success') }}
            </p>
        @endif

    </div>

</div>

<footer>
    © {{ date('Y') }} NovaCode Downloader
</footer>

</body>
</html>
