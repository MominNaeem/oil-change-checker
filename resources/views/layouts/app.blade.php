<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oil Change Checker</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            color: #222;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0,0,0,.12);
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 480px;
        }

        h1 {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 1.75rem;
            color: #111;
        }

        label {
            display: block;
            font-size: .85rem;
            font-weight: 500;
            margin-bottom: .35rem;
            color: #444;
        }

        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: .55rem .75rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: .95rem;
            color: #222;
            background: #fafafa;
            transition: border-color .15s;
        }

        input:focus {
            outline: none;
            border-color: #4a90e2;
            background: #fff;
        }

        .field {
            margin-bottom: 1.25rem;
        }

        .error {
            color: #c0392b;
            font-size: .8rem;
            margin-top: .3rem;
        }

        button[type="submit"], .btn {
            display: inline-block;
            width: 100%;
            padding: .65rem 1rem;
            background: #222;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: .95rem;
            font-weight: 500;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            margin-top: .5rem;
            transition: background .15s;
        }

        button[type="submit"]:hover, .btn:hover {
            background: #444;
        }

        .result-box {
            border-radius: 6px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 1rem;
        }

        .result-box.due {
            background: #fdecea;
            color: #b71c1c;
            border: 1px solid #f5c6c6;
        }

        .result-box.ok {
            background: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #c3e6cb;
        }

        .details {
            border-top: 1px solid #eee;
            padding-top: 1.25rem;
            margin-top: 1.25rem;
        }

        .details dt {
            font-size: .8rem;
            color: #888;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: .15rem;
        }

        .details dd {
            font-size: .95rem;
            color: #222;
            margin-bottom: 1rem;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #222;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="card">
        @yield('content')
    </div>
</body>
</html>
