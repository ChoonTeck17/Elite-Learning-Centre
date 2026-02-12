<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Filament\Resources\ProgramResource\RelationManagers;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;

FilamentColor::register([
    'white' => Color::hex('#ffffff'),
]);

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Programs';
    protected static ?string $navigationGroup = 'Student Management';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Program Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., SPM Mathematics'),
                            
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->placeholder('Describe the program...')
                            ->columnSpanFull(),
                            
                        Forms\Components\Select::make('subject_type')
                            ->label('Subject')
                            ->required()
                            ->options([
                                'Computer Science' => 'Computer Science',
                                'System Design' => 'System Design',
                                'Accounting' => 'Accounting',
                                'Business Studies' => 'Business Studies',
                            ])
                            ->searchable(),
                            
                        Forms\Components\Select::make('class_type')
                            ->required()
                            ->options([
                                'Face to face Class' => 'Face to face Class',
                                'Online Class' => 'Online Class',
                                'Hybrid' => 'Hybrid',
                            ]),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Schedule & Pricing')
                    ->schema([
                        Forms\Components\TextInput::make('duration')
                            ->required()
                            ->numeric()
                            ->maxLength(255)
                            ->placeholder('e.g, 2'),
                            
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('RM')
                            ->placeholder('180.00'),
                            
                        Forms\Components\Toggle::make('status')
                            ->label('Active')
                            ->default(true)
                            ->inline(false),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Subject')
                    ->searchable()
                    ->badge()
                    ->color('primary'),
                    
                Tables\Columns\TextColumn::make('class_type')
                    ->badge()
                    ->colors([
                        'primary' => 'Face to face Class',
                        'white' => 'Hybrid',
                        'info' => 'Online Class',
                    ]),
                    
                Tables\Columns\TextColumn::make('durationddd')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('price')
                    ->money('MYR')
                    ->sortable(),
                    
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Active')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('subject_type')
                    ->label('Subject')
                    ->options([
                        'Mathematics' => 'Mathematics',
                        'English' => 'English',
                        'Science' => 'Science',
                        'Bahasa Malaysia' => 'Bahasa Malaysia',
                        'Physics' => 'Physics',
                        'Chemistry' => 'Chemistry',
                        'Biology' => 'Biology',
                    ]),
                    
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Active')
                    ->boolean()
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', true)->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::where('status', true)->count();
        if ($count === 0){
            return 'warning';
        }else{
            return 'success';
        }
    }
}