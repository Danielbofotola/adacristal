<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Support\Enums\ActionSize;
use Filament\Actions\Action;

class SiteBranding extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static string $view = 'filament.pages.site-branding';

    protected static ?string $navigationLabel = 'Logo & Branding';

    protected static ?int $navigationSort = -1;

    public ?array $data = [];

    public function mount(): void
    {
        $logo = SiteSetting::where('cle', 'logo')->first();
        $favicon = SiteSetting::where('cle', 'favicon')->first();

        $this->form->fill([
            'logo_path' => $logo?->logo_path,
            'favicon_path' => $favicon?->favicon_path,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Logo du site')
                    ->description('Téléchargez le logo qui s\'affichera dans l\'en-tête du site')
                    ->schema([
                        Forms\Components\FileUpload::make('logo_path')
                            ->label('Logo')
                            ->image()
                            ->directory('site-assets')
                            ->required()
                            ->helperText('Format: PNG, JPG, SVG (recommandé pour le logo)'),
                    ]),

                Forms\Components\Section::make('Favicon')
                    ->description('Téléchargez le favicon qui s\'affichera dans l\'onglet du navigateur')
                    ->schema([
                        Forms\Components\FileUpload::make('favicon_path')
                            ->label('Favicon')
                            ->image()
                            ->directory('site-assets')
                            ->required()
                            ->helperText('Format: PNG 32x32px, ICO'),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Enregistrer')
                ->submit('save')
                ->size(ActionSize::Large),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        if ($data['logo_path']) {
            SiteSetting::updateOrCreate(
                ['cle' => 'logo'],
                [
                    'valeur' => 'logo',
                    'logo_path' => $data['logo_path'],
                    'description' => 'Logo du site',
                ]
            );
        }

        if ($data['favicon_path']) {
            SiteSetting::updateOrCreate(
                ['cle' => 'favicon'],
                [
                    'valeur' => 'favicon',
                    'favicon_path' => $data['favicon_path'],
                    'description' => 'Favicon du site',
                ]
            );
        }

        $this->redirect(static::getUrl(), navigate: true);
    }
}
