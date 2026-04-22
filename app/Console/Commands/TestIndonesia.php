<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestIndonesia extends Command
{
    protected $signature = 'test:indonesia';
    protected $description = 'Test Indonesia package data format';

    public function handle()
    {
        try {
            $provinces = \Indonesia::allProvinces();
            
            $this->info('Type: ' . gettype($provinces));
            $this->info('Is array: ' . (is_array($provinces) ? 'yes' : 'no'));
            $this->info('Is object: ' . (is_object($provinces) ? 'yes' : 'no'));
            $this->info('Count: ' . count($provinces));
            
            if (count($provinces) > 0) {
                $first = null;
                if (is_array($provinces)) {
                    $first = $provinces[0];
                    $this->info('First is array: yes');
                } else {
                    $first = $provinces->first();
                    $this->info('First is array: no');
                }
                
                $this->info('First item type: ' . gettype($first));
                $this->info('First item: ' . json_encode($first, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            }
            
            // Also try converting
            $this->line('---');
            $this->info('As array: ' . json_encode(is_object($provinces) ? $provinces->toArray() : $provinces, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '');
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error('Stack: ' . $e->getTraceAsString());
        }
    }
}
