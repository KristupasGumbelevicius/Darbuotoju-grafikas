<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background: #f9f9f9;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }
        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 8px 8px;
            border: 1px solid #e0e0e0;
        }
        .info-box {
            background: #f0f4ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .details {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: 600;
            color: #667eea;
        }
        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        .action-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .badge-created {
            background: #d4edda;
            color: #155724;
        }
        .badge-updated {
            background: #fff3cd;
            color: #856404;
        }
        .badge-deleted {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Darbo Grafiko Pranešimas</h2>
        </div>
        
        <div class="content">
            <p>Sveiki, <strong>{{ $employeeName }}</strong>!</p>
            
            <div class="action-badge badge-{{ $action }}">
                @if($action === 'created')
                    ✓ Naujas grafikas
                @elseif($action === 'updated')
                    ✎ Grafikas pakeistas
                @elseif($action === 'deleted')
                    ✕ Grafikas ištrintas
                @endif
            </div>
            
            <p>Jūsų darbo grafike buvo atlikti šie pakeitimai:</p>
            
            <div class="details">
                <div class="detail-row">
                    <span class="detail-label">Data:</span>
                    <span>{{ \Carbon\Carbon::parse($schedule->date)->format('Y-m-d') }}</span>
                </div>
                @unless($action === 'deleted')
                    @php
                        try {
                            $startFormatted = $schedule->start_time ? \Carbon\Carbon::parse($schedule->start_time)->format('H:i') : '-';
                        } catch (\Exception $e) {
                            $startFormatted = $schedule->start_time ?? '-';
                        }

                        try {
                            $endFormatted = $schedule->end_time ? \Carbon\Carbon::parse($schedule->end_time)->format('H:i') : '-';
                        } catch (\Exception $e) {
                            $endFormatted = $schedule->end_time ?? '-';
                        }
                    @endphp
                    <div class="detail-row">
                        <span class="detail-label">Pradžia:</span>
                        <span>{{ $startFormatted }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Pabaiga:</span>
                        <span>{{ $endFormatted }}</span>
                    </div>
                @else
                    <div class="detail-row">
                        <span class="detail-label">Statusas:</span>
                        <span>Grafikas ištrintas</span>
                    </div>
                @endunless
            </div>
            
            <div class="info-box">
                <strong>Svarbu!</strong> Jei turite klausimų dėl savo grafiko, susisiekite su vadybininku per žinutės sistemą mūsų platformoje arba atsakykite į šį el. laišką.
            </div>
            
            <p>
                <a href="http://127.0.0.1:9000" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                    Atidaryti grafikų sistemą
                </a>
            </p>
        </div>
        
        <div class="footer">
            <p>Darbuotojų Grafikų Sistema</p>
            <p>© 2026 - Šis el. laiškas skirtas tik gavėjui</p>
        </div>
    </div>
</body>
</html>
