<?php

namespace Wyverent\Core;

use Illuminate\Support\ServiceProvider;

final class CoreServiceProvider extends ServiceProvider
{
    public function register()
    {
        Kesh::warm();
    }

    public function boot()
    {
        Kesh::warm();
    }
}
