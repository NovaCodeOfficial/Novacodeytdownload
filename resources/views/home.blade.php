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

        .result-box {
            margin: 30px auto;
            padding: 24px;
            max-width: 650px;
            background: #181818;
            border: 1px solid #333;
            border-radius: 14px;
            color: white;
            text-align: left;
        }

        .result-box h2 {
            margin-bottom: 20px;
            font-size: 22px;
        }

        .result-box p {
            padding: 10px;
            margin: 8px 0;
            background: #252525;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        .result-box p:first-of-type {
            color: #4ade80;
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
                $metadata = $result['metadata'];
                $source = $result['source'];
            @endphp

            <div class="result-box">
                <h2>Analysis Result</h2>

                <p>
                    Status:
                    {{ $metadata['success'] ? 'Successfully analyzed' : 'Failed' }}
                </p>

                <p>
                    Platform: {{ $source['name'] }}
                </p>

                <p>
                    Domain: {{ $metadata['host'] }}
                </p>

                <p>
                    URL: {{ $metadata['url'] }}
                </p>

                <p>
                    Protocol: {{ $metadata['scheme'] }}
                </p>

                <p>
                    Path: {{ $metadata['path'] }}
                </p>

                <p>
                    Source status:
                    {{ $source['supported'] ? 'Recognized' : 'Unknown source' }}
                </p>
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
