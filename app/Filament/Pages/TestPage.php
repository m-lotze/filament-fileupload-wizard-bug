<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class TestPage extends Page implements HasForms
{
	use InteractsWithForms;
	
    protected string $view = 'filament.pages.test-page';
	
	public array $data = [
		'first_file' => null,
		'second_file' => null
	];
	
	public function form(Schema $schema): Schema
    {
        return $schema->components([
            Wizard::make([
                Step::make('First')
                    ->schema([
                        FileUpload::make('first_file')
                            ->storeFiles(false)
                    ]),
                Step::make('Second')
                    ->schema([
                        FileUpload::make('second_file')
                            ->storeFiles(false)
                    ]),
				])
        ])->statePath('data');
    }
}
