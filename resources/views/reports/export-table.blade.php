<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #2c2c2c;
            margin: 24px;
        }
        h1 {
            margin: 0 0 4px;
            color: #8a3f55;
            font-size: 24px;
        }
        p {
            margin: 0 0 18px;
            color: #7a6f6a;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th, td {
            border: 1px solid #e7d8dd;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background: #f4dde4;
            color: #8a3f55;
        }
        tbody tr:nth-child(even) {
            background: #fcf8f9;
        }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>Generated: {{ $generatedAt }}</p>

    <table>
        <thead>
            <tr>
                @foreach ($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}">No records available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
