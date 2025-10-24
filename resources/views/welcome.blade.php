<!DOCTYPE html>
<html>
<head>
    <title>Hello Laravel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 80px;
            background-color: #f7f7f7;
        }
        input {
            font-size: 1rem;
            padding: 8px;
            margin: 5px;
            width: 120px;
        }
        button {
            padding: 10px 20px;
            background-color: royalblue;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
        }
        .result {
            margin-top: 20px;
            font-size: 1.5rem;
            color: darkgreen;
        }
        .history {
            margin-top: 30px;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 15px;
        }
    </style>
</head>
<body>
    <h1>Hello World from Laravel 🎉</h1>

    <form method="POST" action="/add">
        @csrf
        <input type="number" step="any" name="n1" value="{{ $n1 ?? '' }}" placeholder="First number">
        <input type="number" step="any" name="n2" value="{{ $n2 ?? '' }}" placeholder="Second number">
        <button type="submit">Add</button>
    </form>

    @isset($result)
        <div class="result">Result: {{ $result }}</div>
    @endisset

    @if(isset($history) && count($history))
        <div class="history">
            <h3>Last 5 Additions</h3>
            <table>
                <tr>
                    <th>#</th>
                    <th>N1</th>
                    <th>N2</th>
                    <th>Result</th>
                    <th>Time</th>
                </tr>
                @foreach($history as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->n1 }}</td>
                        <td>{{ $item->n2 }}</td>
                        <td>{{ $item->result }}</td>
                        <td>{{ $item->created_at->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    @endif
</body>
</html>