<?php

namespace App\Filament\Koordinator\Resources\Mitras\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;

class MitraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Informasi Mitra")
                    ->description('Informasi mengenai mitra.')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        FileUpload::make('logo')
                            ->label('Logo Mitra')
                            ->disk('public')
                            ->directory('mitra/logo')
                            ->maxSize(2048)
                            ->image()
                            ->imageEditor()
                            ->avatar()
                            ->helperText('Maks. 2 MB. Format JPG / PNG.')
                            ->columnSpanFull(),
                        TextInput::make('name')
                            ->label('Nama Mitra')
                            ->required()
                            ->columnSpan(1),
                        Select::make('industry_type')
                            ->label('Jenis Industri')
                            ->options([
                                'Software House' => 'Software House',
                                'SaaS (Software as a Service)' => 'SaaS (Software as a Service)',
                                'Startup Digital' => 'Startup Digital',
                                'Fintech' => 'Fintech',
                                'Edutech' => 'Edutech',
                                'Healthtech' => 'Healthtech',
                                'E-Commerce' => 'E-Commerce',
                                'Artificial Intelligence (AI)' => 'Artificial Intelligence (AI)',
                                'Cybersecurity' => 'Cybersecurity',
                                'Game Development' => 'Game Development',
                                'Mobile App Development' => 'Mobile App Development',
                                'Web Development' => 'Web Development',
                                'IT Consulting' => 'IT Consulting',
                                'Cloud Computing' => 'Cloud Computing',
                                'Data Analytics & Big Data' => 'Data Analytics & Big Data',
                                'Internet of Things (IoT)' => 'Internet of Things (IoT)',
                                'Blockchain & Web3' => 'Blockchain & Web3',
                                'ERP & CRM Solutions' => 'ERP & CRM Solutions',
                                'Digital Agency' => 'Digital Agency',
                                'Telecommunication' => 'Telecommunication',
                                'System Integrator' => 'System Integrator',
                                'Robotics & Automation' => 'Robotics & Automation',
                                'Computer Vision' => 'Computer Vision',
                                'DevOps & Infrastructure' => 'DevOps & Infrastructure',
                                'UI/UX Design' => 'UI/UX Design',
                                'AI Startup' => 'AI Startup',
                                'Lainnya' => 'Lainnya',
                            ])
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpan(1),
                        Textarea::make('address')
                            ->label('Lokasi/Alamat')
                            ->default(null)
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),

                Section::make("Data Mentor")
                    ->description('Informasi mengenai data mentor di perusahaan mitra.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        Repeater::make('mentors')
                            ->label('Mentor')
                            ->schema([
                                Hidden::make('id'),
                                TextInput::make('full_name')
                                    ->label('Nama Mentor')
                                    ->required()
                                    ->columnSpanFull(),

                            ])
                            ->defaultItems(0)
                            ->collapsible()
                            ->itemLabel(fn($state) => $state['full_name'] ?? 'Mentor Baru')
                            ->columnSpanFull(),
                    ])->columns(2)->columnSpanFull(),
            ]);

    }

    /**
     * Infolist untuk halaman View Mitra
     */
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mitra')
                    ->icon('heroicon-o-building-office-2')
                    ->schema([
                        ImageEntry::make('logo')
                            ->label('Logo Mitra')
                            ->disk('public')
                            ->defaultImageUrl(fn($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->name ?? 'U') . '&color=2563eb&background=EFF6FF')
                            ->circular()
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->label('Nama Mitra'),
                        TextEntry::make('industry_type')
                            ->label('Jenis Industri'),
                        TextEntry::make('address')
                            ->label('Lokasi/Alamat')
                            ->columnSpanFull(),
                    ])->columnSpanFull(),

                Section::make('Data Mentor')
                    ->description('Daftar mentor di perusahaan mitra ini.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        RepeatableEntry::make('mentors')
                            ->label('')
                            ->schema([
                                TextEntry::make('full_name')
                                    ->label('Nama Mentor'),
                            ])
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
