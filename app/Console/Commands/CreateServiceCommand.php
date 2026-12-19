<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\GeneratorCommand;

class CreateServiceCommand extends GeneratorCommand
{
    protected $signature = "make:service {name}";
    protected $description = "This command creates a service usually serves a controller.";

    protected function getDefaultNamespace($rootNamespace){
        return $rootNamespace.'\Services';
    }

    protected function getStub(){
        return base_path('stubs/service.stub');
    }
}
