<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;
use App\Models\Policy;

class HeaderComposer
{
    public function compose(View $view)
    {
        $categories = collect();
        $policies = collect();
        
        if (Schema::hasTable('categories')) {
                $categories = Category::orderBy('name')->get();
        }
        if (Schema::hasTable('policies')) {
                $policies = Policy::orderBy('title')->get();
        }

        $view->with([
            'categories' => $categories,
            'policies' => $policies,
        ]);
    }
}
