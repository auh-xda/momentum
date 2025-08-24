<?php

namespace Database\Seeders\v_0_1_0;

use App\Http\Controllers\FormController;
use Illuminate\Database\Seeder;
use Illuminate\Http\Request;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->seedEndpointForm();
    }

    private function seedEndpointForm(): void
    {
        $formsToSeed = json_decode(file_get_contents(__DIR__ . '/forms.json'), true);

        foreach ($formsToSeed as $form) {
            $formController = new FormController();
            $formController->storeForm(new Request($form));
        }
    }
}
