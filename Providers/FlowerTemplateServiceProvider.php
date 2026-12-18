<?php

namespace Templates\Flower\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class FlowerTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Flower';

    protected string $moduleNameLower = 'flower';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
