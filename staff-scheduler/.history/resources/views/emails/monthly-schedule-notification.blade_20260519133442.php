<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { max-width: 700px; margin: 0 auto; padding: 20px; }
        .header { background: #667eea; color: #fff; padding: 16px; border-radius: 6px; text-align: center; }
        .list { background: #fff; padding: 20px; border: 1px solid #eaeaea; border-radius: 6px; margin-top: 12px; }
        .row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f2f2f2; }
        .row:last-child { border-bottom: none; }
        .footer { color: #999; font-size: 12px; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Jūsų grafikų apžvalga</h2>
        </div>

        <p>Sveiki, <strong>{{ $employeeName }}</strong>,</p>

        <p>Žemiau rasite naujai sugeneruotus arba atnaujintus jūsų grafikus už pasirinktą mėnesį:</p>

        <div class="list">
            @if($schedules->isEmpty())
                <p>Nėra grafikų.</p>
            @else
                @foreach($schedules as $s)
                    <div class="row">
                        <div>{{ \Carbon\Carbon::parse($s->date)->format('Y-m-d') }}</div>
                        <div>{{ \Carbon\Carbon::createFromFormat('H:i:s', $s->start_time)->format('H:i') }} — {{ \Carbon\Carbon::createFromFormat('H:i:s', $s->end_time)->format('H:i') }}</div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="footer">
            <p>Jeigu turite klausimų — susisiekite su vadybininku per pranešimų sistemą.</p>
        </div>
    </div>
</body>
</html>
