<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\Project;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category')
                    ->label('Kategori Multidisiplin')
                    ->options(array_combine(Project::CATEGORIES, Project::CATEGORIES))
                    ->default('3D Visualization')
                    ->required(),
                TextInput::make('title')
                    ->label('Judul Proyek')
                    ->placeholder('Interactive Architectural Walkthrough Unreal Engine 5')
                    ->required()
                    ->maxLength(255),
                Select::make('role')
                    ->label('Peran / Role Teknis')
                    ->options(array_combine(Project::ROLES, Project::ROLES))
                    ->default('3D Generalist')
                    ->required(),
                Textarea::make('description')
                    ->label('Deskripsi Singkat & Lingkup Tugas')
                    ->maxLength(280)
                    ->rows(3)
                    ->required(),
                FileUpload::make('thumbnail_path')
                    ->label('Upload Thumbnail / Sampul Proyek (16:9)')
                    ->disk('public')
                    ->directory('projects')
                    ->image()
                    ->maxSize(5120)
                    ->acceptedFileTypes(['image/png', 'image/webp', 'image/jpeg']),
                TagsInput::make('tech_stack')
                    ->label('Stack Teknologi & Tools')
                    ->default(['Blender Cycles', 'Unreal Engine 5', 'Photorealistic PBR'])
                    ->required(),
                Toggle::make('is_published')
                    ->label('Tampilkan di Portofolio Publik')
                    ->default(true),
                Checkbox::make('is_featured')
                    ->label('Tandai sebagai Proyek Unggulan (Featured Project)')
                    ->default(true),
                CheckboxList::make('notify_channels')
                    ->label('Kirim notifikasi otomatis ke')
                    ->options([
                        'ArtStation' => 'ArtStation',
                        'LinkedIn'   => 'LinkedIn',
                    ]),
            ]);
    }
}
