<!DOCTYPE html>
<html>
<head>
    <title>Import Indonesia Regional Data</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 900px; 
            margin: 50px auto; 
            padding: 20px;
            background: #f9f9f9;
        }
        .container { 
            background: #f5f5f5; 
            padding: 30px; 
            border-radius: 8px; 
        }
        .info { 
            background: #e3f2fd; 
            padding: 15px; 
            border-left: 4px solid #2196f3; 
            margin: 20px 0; 
            border-radius: 4px;
        }
        .success { 
            background: #e8f5e9; 
            padding: 15px; 
            border-left: 4px solid #4caf50; 
            margin: 20px 0;
            border-radius: 4px;
        }
        .warning { 
            background: #fff3e0; 
            padding: 15px; 
            border-left: 4px solid #ff9800; 
            margin: 20px 0;
            border-radius: 4px;
        }
        code { 
            background: #333; 
            color: #0f0; 
            padding: 15px; 
            border-radius: 4px; 
            display: block; 
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            overflow-x: auto;
        }
        a {
            color: #2196f3;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        h1 { 
            color: #333; 
            border-bottom: 3px solid #2196f3;
            padding-bottom: 10px;
        }
        h2 { 
            color: #2196f3; 
            margin-top: 30px; 
            font-size: 24px;
        }
        .stats { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
            margin: 20px 0; 
        }
        .stat-box { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-number { 
            font-size: 32px; 
            font-weight: bold; 
            color: #2196f3; 
        }
        .stat-label { 
            color: #666; 
            margin-top: 10px;
            font-size: 14px;
        }
        ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        li {
            margin: 5px 0;
        }
        .button {
            display: inline-block;
            background: #2196f3;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            margin: 10px 5px 10px 0;
        }
        .button:hover {
            background: #1976d2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Import Indonesia Regional Data</h1>
        
        <div class="warning">
            <strong>⚠️ Current Database Stats:</strong>
            <div class="stats">
                <div class="stat-box">
                    <div class="stat-number">{{ $dbStats['provinces'] }}</div>
                    <div class="stat-label">Provinces</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">{{ $dbStats['cities'] }}</div>
                    <div class="stat-label">Cities</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">{{ $dbStats['districts'] }}</div>
                    <div class="stat-label">Districts</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">{{ $dbStats['villages'] }}</div>
                    <div class="stat-label">Villages</div>
                </div>
            </div>
        </div>

        <h2>🚀 Method 1: Using Artisan Command (⭐ Recommended)</h2>
        <div class="info">
            <p>Run this command in your terminal to import all regional data from the external API:</p>
            <code>php artisan import:indonesia-regions</code>
            <p><strong>Advantages:</strong></p>
            <ul>
                <li>✅ Can be run anytime</li>
                <li>✅ Updates existing data automatically</li>
                <li>✅ Shows real-time progress</li>
                <li>✅ Better error handling</li>
            </ul>
        </div>

        <h2>🌱 Method 2: Using Database Seeder</h2>
        <div class="info">
            <p>Run this command in your terminal to seed data using Laravel seeders:</p>
            <code>php artisan db:seed --class=IndonesiaRegionsSeeder</code>
            <p><strong>Or for fresh installation:</strong></p>
            <code>php artisan migrate:fresh --seed</code>
            <p><strong>Note:</strong> Make sure to add IndonesiaRegionsSeeder to DatabaseSeeder.php first</p>
        </div>

        <h2>📝 Adding to DatabaseSeeder</h2>
        <div class="info">
            <p>Edit <code style="display: inline; padding: 2px 5px; background: #e0e0e0; color: #333;">database/seeders/DatabaseSeeder.php</code> and add this inside the run() method:</p>
            <code>$this->call([
    IndonesiaRegionsSeeder::class,
]);</code>
        </div>

        <h2>🔍 Data Source</h2>
        <div class="success">
            <p><strong>External API:</strong> <a href="https://api-regional-indonesia.vercel.app/" target="_blank">https://api-regional-indonesia.vercel.app/</a></p>
            <p>Data includes:</p>
            <ul>
                <li>📍 38 Provinces</li>
                <li>🏙️ Cities/Regencies (Kota/Kabupaten)</li>
                <li>🏘️ Districts (Kecamatan)</li>
                <li>🏡 Villages (Desa/Kelurahan)</li>
            </ul>
        </div>

        <h2>✅ Verify Import</h2>
        <div class="info">
            <p>After importing, check the stats above. Numbers should be greater than 0.</p>
            <p>You can also test the form by clicking the button below:</p>
            <a href="/population/create" class="button">🔗 Go to Population Form</a>
        </div>

        <h2>🛠️ Troubleshooting</h2>
        <div class="warning">
            <p><strong>If import fails:</strong></p>
            <ul>
                <li>Check your internet connection</li>
                <li>Ensure the external API is accessible</li>
                <li>Check Laravel logs: <code style="display: inline; padding: 2px 5px; background: #e0e0e0; color: #333;">storage/logs/laravel.log</code></li>
                <li>Make sure migrations have run: <code style="display: inline; padding: 2px 5px; background: #e0e0e0; color: #333;">php artisan migrate</code></li>
            </ul>
        </div>
    </div>
</body>
</html>
