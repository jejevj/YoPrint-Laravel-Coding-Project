<?php

namespace App\Services;

use Illuminate\Support\Facades\Route;

class MenuService
{
    public function getItems(): array
    {
        $items = config('menu.items', []);
        
        return array_map(function ($item) {
            $item['url'] = route($item['route']);
            $item['isActive'] = $this->isActive($item['active'] ?? []);
            
            return $item;
        }, $items);
    }

    protected function isActive(array $activePatterns): bool
    {
        $currentRoute = Route::currentRouteName();
        
        if (!$currentRoute) {
            return false;
        }
        
        foreach ($activePatterns as $pattern) {
            if (str_ends_with($pattern, '.*')) {
                $prefix = str_replace('.*', '', $pattern);
                if (str_starts_with($currentRoute, $prefix . '.')) {
                    return true;
                }
            } elseif ($currentRoute === $pattern) {
                return true;
            }
        }
        
        return false;
    }
}