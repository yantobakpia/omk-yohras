<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * @property-read Form $form
 */
class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Identitas Situs';

    protected static ?string $title = 'Identitas Situs';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.manage-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'omk_name' => Setting::get('omk_name'),
            'parish_name' => Setting::get('parish_name'),
            'tagline' => Setting::get('tagline'),
            'description' => Setting::get('description'),
            'address' => Setting::get('address'),
            'phone' => Setting::get('phone'),
            'email' => Setting::get('email'),
            'instagram_url' => Setting::get('instagram_url'),
            'youtube_url' => Setting::get('youtube_url'),
            'logo' => Setting::get('logo'),
            'hero_image' => Setting::get('hero_image'),
            'color_hero_parish' => Setting::get('color_hero_parish'),
            'color_hero_name' => Setting::get('color_hero_name'),
            'color_hero_tagline' => Setting::get('color_hero_tagline'),
            'color_hero_description' => Setting::get('color_hero_description'),
            'color_footer_background' => Setting::get('color_footer_background'),
            'color_footer_text' => Setting::get('color_footer_text'),
            'color_footer_accent' => Setting::get('color_footer_accent'),
            'hero_opacity' => Setting::heroOverlay()['opacity'],
            'hero_smoke' => Setting::heroOverlay()['smoke'],
            'palette' => Setting::paletteEditorRows(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas')->schema([
                    Forms\Components\TextInput::make('omk_name')
                        ->label('Nama organisasi')
                        ->required()
                        ->maxLength(120)
                        ->columnSpanFull()
                        ->helperText('Nama lengkap hingga 120 karakter akan disimpan.'),
                    Forms\Components\TextInput::make('parish_name')
                        ->label('Nama paroki')
                        ->maxLength(120),
                    Forms\Components\TextInput::make('tagline')
                        ->label('Slogan singkat')
                        ->maxLength(160),
                    Forms\Components\FileUpload::make('logo')
                        ->label('Logo')
                        ->image()
                        ->disk('public')
                        ->directory('identitas')
                        ->maxSize(1024)
                        ->helperText('PNG transparan, maksimal 1 MB.'),
                    Forms\Components\FileUpload::make('hero_image')
                        ->label('Foto latar header beranda')
                        ->image()
                        ->disk('public')
                        ->directory('identitas')
                        ->maxSize(4096)
                        ->imageEditor()
                        ->helperText('Maksimal 4 MB. Rasio mendatar (16:9) paling sesuai; teks header tetap terbaca.'),
                    Forms\Components\ColorPicker::make('color_hero_parish')
                        ->label('Warna nama paroki')
                        ->helperText('Kosongkan untuk warna bawaan.'),
                    Forms\Components\ColorPicker::make('color_hero_name')
                        ->label('Warna nama organisasi'),
                    Forms\Components\ColorPicker::make('color_hero_tagline')
                        ->label('Warna slogan singkat'),
                    Forms\Components\ColorPicker::make('color_hero_description')
                        ->label('Warna deskripsi singkat'),
                    Forms\Components\ColorPicker::make('color_footer_background')
                        ->label('Warna latar footer'),
                    Forms\Components\ColorPicker::make('color_footer_text')
                        ->label('Warna teks footer'),
                    Forms\Components\ColorPicker::make('color_footer_accent')
                        ->label('Warna judul dan aksen footer'),
                    Forms\Components\TextInput::make('hero_opacity')
                        ->label('Opasitas foto header (%)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(fn (): int => Setting::heroOverlay()['opacity'])
                        ->helperText('0 = foto tidak terlihat, 100 = foto penuh.'),
                    Forms\Components\TextInput::make('hero_smoke')
                        ->label('Kegelapan smoke header (%)')
                        ->numeric()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(fn (): int => Setting::heroOverlay()['smoke'])
                        ->helperText('0 = tanpa lapisan gelap, 100 = sangat gelap.'),
                ])->columns(2),
                Forms\Components\Section::make('Deskripsi Singkat')->schema([
                    Forms\Components\Textarea::make('description')
                        ->label('Tentang kami (ringkas)')
                        ->rows(5)
                        ->maxLength(1000)
                        ->columnSpanFull(),
                ]),
                Forms\Components\Section::make('Kontak dan Media Sosial')->schema([
                    Forms\Components\Textarea::make('address')
                        ->label('Alamat sekretariat')
                        ->rows(2),
                    Forms\Components\TextInput::make('phone')
                        ->label('Nomor telepon / WhatsApp')
                        ->tel()
                        ->maxLength(30),
                    Forms\Components\TextInput::make('email')
                        ->label('Email resmi')
                        ->email()
                        ->maxLength(120),
                    Forms\Components\TextInput::make('instagram_url')
                        ->label('Tautan Instagram')
                        ->url()
                        ->maxLength(200),
                    Forms\Components\TextInput::make('youtube_url')
                        ->label('Tautan YouTube')
                        ->url()
                        ->maxLength(200),
                ])->columns(2),
                Forms\Components\Section::make('Warna Situs')
                    ->description('Atur warna latar dan teks situs publik. Kosongkan untuk memakai warna bawaan.')
                    ->schema([
                        Forms\Components\Repeater::make('palette')
                            ->label('Daftar warna')
                            ->hiddenLabel()
                            ->addable(false)
                            ->deletable(false)
                            ->reorderable(false)
                            ->columns(3)
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Bagian')
                                    ->disabled()
                                    ->dehydrated(),
                                Forms\Components\Hidden::make('background_key'),
                                Forms\Components\Hidden::make('text_key'),
                                Forms\Components\ColorPicker::make('background')
                                    ->label('Warna latar'),
                                Forms\Components\ColorPicker::make('text')
                                    ->label('Warna teks'),
                            ])
                            ->default(fn (): array => Setting::paletteEditorRows()),
                    ])->columns(1),            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $palette = $state['palette'] ?? [];
        unset($state['palette']);

        foreach ($state as $key => $value) {
            Setting::put($key, filled($value) ? (string) $value : null);
        }

        foreach ($palette as $row) {
            foreach (['background', 'text'] as $slot) {
                $key = $row["{$slot}_key"] ?? null;

                if (! $key) {
                    continue;
                }

                $value = $row[$slot] ?? null;
                Setting::put($key, Setting::isHexColor($value) ? $value : null);
            }
        }

        Notification::make()
            ->title('Identitas situs diperbarui')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('visit')
                ->label('Buka situs')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn (): string => route('beranda'))
                ->openUrlInNewTab(),
        ];
    }
}
