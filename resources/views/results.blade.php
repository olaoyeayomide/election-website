<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Election Results</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f7fa; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; }
        h1 { text-align: center; margin-bottom: 20px; }
        .position { margin-bottom: 30px; border-bottom: 1px solid #ddd; padding-bottom: 20px; }
        .candidate { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .winner { font-weight: bold; color: #2563eb; }
    </style>
</head>
<body>
<div class="container">
    <h1>Election Results</h1>

    @foreach($results as $result)
        <div class="position">
            <h3>{{ $result['position'] }}</h3>

            @foreach($result['candidates'] as $c)
                <div class="candidate">
                    <span>{{ $c['candidate']->student->full_name }}</span>
                    <span>{{ $c['votes'] }} votes</span>
                </div>
            @endforeach

            <div class="winner">
                Winner: {{ $result['winner']['candidate']->student->full_name }}
            </div>
        </div>
    @endforeach
</div>
</body>
</html>
