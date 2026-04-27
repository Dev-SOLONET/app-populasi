<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DebugApiFormat extends Command
{
    protected $signature = 'debug:api-format';
    protected $description = 'Debug API response format for Indonesia regions';

    public function handle()
    {
        $this->info('Testing API format...');
        
        try {
            $response = Http::get('https://api-regional-indonesia.vercel.app/api/provinces');
            
            $this->line('Status: ' . $response->status());
            $this->line('Headers: ' . json_encode($response->headers()));
            
            $data = $response->json();
            
            $this->line('Full Response:');
            $this->line(json_encode($data, JSON_PRETTY_PRINT));
            
            $this->line('');
            $this->line('Type of response: ' . gettype($data));
            
            if (is_array($data)) {
                $this->line('Array keys: ' . implode(', ', array_keys($data)));
                $this->line('Array count: ' . count($data));
                
                if (count($data) > 0) {
                    $first = $data[0];
                    if (is_array($first)) {
                        $this->line('First item keys: ' . implode(', ', array_keys($first)));
                        $this->line('First item: ' . json_encode($first, JSON_PRETTY_PRINT));
                    }
                }
            }
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
