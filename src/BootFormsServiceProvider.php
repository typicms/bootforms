<?php

namespace TypiCMS\BootForms;

use Illuminate\Contracts\Session\Session;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use TypiCMS\Form\ErrorStore\IlluminateErrorStore;
use TypiCMS\Form\FormBuilder;
use TypiCMS\Form\OldInput\IlluminateOldInputProvider;

class BootFormsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerErrorStore();
        $this->registerOldInput();
        $this->registerFormBuilder();
        $this->registerBasicFormBuilder();
        $this->registerHorizontalFormBuilder();
        $this->registerBootForm();
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'bootform');

        Blade::anonymousComponentNamespace('bootform::components', 'bootform');
    }

    protected function registerErrorStore(): void
    {
        $this->app->singleton('typicms.form.errorstore', fn (Application $app): IlluminateErrorStore => new IlluminateErrorStore($app->make(Session::class)));
    }

    protected function registerOldInput(): void
    {
        $this->app->singleton('typicms.form.oldinput', fn (Application $app): IlluminateOldInputProvider => new IlluminateOldInputProvider($app->make(Session::class)));
    }

    protected function registerFormBuilder(): void
    {
        $this->app->singleton('typicms.form', function (Application $app): FormBuilder {
            $formBuilder = new FormBuilder;
            $formBuilder->setErrorStore($app->make('typicms.form.errorstore'));
            $formBuilder->setOldInputProvider($app->make('typicms.form.oldinput'));
            $formBuilder->setToken($app->make(Session::class)->token());

            return $formBuilder;
        });
    }

    protected function registerBasicFormBuilder(): void
    {
        $this->app->singleton('typicms.bootform.basic', fn (Application $app): BasicFormBuilder => new BasicFormBuilder($app->make('typicms.form')));
    }

    protected function registerHorizontalFormBuilder(): void
    {
        $this->app->singleton('typicms.bootform.horizontal', fn (Application $app): HorizontalFormBuilder => new HorizontalFormBuilder($app->make('typicms.form')));
    }

    protected function registerBootForm(): void
    {
        $this->app->singleton('typicms.bootform', fn (Application $app): BootForm => new BootForm($app->make('typicms.bootform.basic'), $app->make('typicms.bootform.horizontal')));
    }
}
