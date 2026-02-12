<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EnrollmentResource\Pages;
use App\Filament\Resources\EnrollmentResource\RelationManagers;
use App\Models\Enrollment;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EnrollmentResource extends Resource
{
    protected static ?string $model = Enrollment::class;
    protected static ?string $navigationIcon = 'heroicon-c-academic-cap';
    protected static ?string $navigationLabel = 'Enrollments';
    protected static ?string $navigationGroup = 'Student Management';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Student Information')
                    ->schema([
                        Forms\Components\TextInput::make('student_name')
                            ->required()
                            ->maxLength(255),
                            
                        Forms\Components\DatePicker::make('date_of_birth')
                            ->label('Date of Birth'),
                            
                        Forms\Components\Select::make('grade_level')
                            ->options([
                                'SPM Graduate' => 'SPM Graduate',
                                'STPM Graduate' => 'STPM Graduate',
                            ])
                            ->required(),
                    ])->columns(3),
                    
                Forms\Components\Section::make('Parent/Guardian Information')
                    ->schema([
                        Forms\Components\TextInput::make('parent_name')
                            ->required()
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('parent_email')
                            ->email()
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('parent_phone')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                            
                        Forms\Components\Textarea::make('address')
                            ->rows(3)
                            ->columnSpanFull(),
                            
                        Forms\Components\TextInput::make('emergency_contact')
                            ->tel()
                            ->maxLength(255),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Enrollment Details')
                    ->schema([
                        Forms\Components\Select::make('program_id')
                            ->label('Program')
                            ->relationship('program', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $program = \App\Models\Program::find($state);
                                if ($program) {
                                    $set('monthly_fee', $program->price);
                                }
                            }),
                            
                        Forms\Components\Select::make('status')
                            ->options([
                                'new' => 'New Application',
                                'reviewing' => 'Under Review',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'active' => 'Active Student',
                                'completed' => 'Completed',
                                'dropped' => 'Dropped',
                            ])
                            ->required()
                            ->default('new'),
                            
                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending' => 'Payment Pending',
                                'paid' => 'Paid',
                                'overdue' => 'Overdue',
                                'partial' => 'Partially Paid',
                                'waived' => 'Fee Waived',
                            ])
                            ->default('pending'),
                            
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date'),
                            
                        Forms\Components\DatePicker::make('end_date')
                            ->label('End Date'),
                        
                        Forms\Components\TextInput::make('monthly_fee')
                            ->numeric()
                            ->prefix('RM')
                            ->step(0.01),
                    ])->columns(2),
                    
                Forms\Components\Section::make('Review Information')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->rows(3)
                            ->columnSpanFull(),
                            
                        Forms\Components\Textarea::make('rejection_reason')
                            ->rows(3)
                            ->visible(fn ($get) => $get('status') === 'rejected')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('student_name')
                    ->label('Student')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Parent')
                    ->searchable()
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('mobile')
                    ->label('Phone')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-phone'),
                    
                Tables\Columns\TextColumn::make('program.name')
                    ->label('Program')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'info' => 'new',
                        'warning' => 'reviewing',
                        'success' => fn ($state) => in_array($state, ['approved', 'active', 'completed']),
                        'danger' => 'rejected',
                        'gray' => 'dropped',
                    ])
                    ->formatStateUsing(fn ($record) => $record->getStatusLabel()),
                    
                Tables\Columns\BadgeColumn::make('payment_status')
                    ->label('Payment')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger' => 'overdue',
                        'info' => 'partial',
                        'gray' => 'waived',
                    ])
                    ->formatStateUsing(fn ($record) => $record->getPaymentStatusLabel())
                    ->toggleable(),
                    
                Tables\Columns\TextColumn::make('monthly_fee')
                    ->money('MYR')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Applied On')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->since()
                    ->description(fn ($record) => $record->created_at->diffForHumans()),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'reviewing' => 'Reviewing',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'active' => 'Active',
                        'completed' => 'Completed',
                        'dropped' => 'Dropped',
                    ])
                    ->default('new'),
                    
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'overdue' => 'Overdue',
                        'partial' => 'Partial',
                        'waived' => 'Waived',
                    ]),
            ])
            ->actions([
                // Start Review Action
                Tables\Actions\Action::make('start_review')
                    ->label('Review')
                    ->icon('heroicon-o-eye')
                    ->color('warning')
                    ->visible(fn (Enrollment $record) => $record->status === 'new')
                    ->requiresConfirmation()
                    ->action(function (Enrollment $record) {
                        $record->update([
                            'status' => 'reviewing',
                            'reviewed_at' => now(),
                            'reviewed_by' => Auth::id(),
                        ]);
                        
                        Notification::make()
                            ->success()
                            ->title('Enrollment under review')
                            ->send();
                    }),
                
                // Approve Action (Creates Student)
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Enrollment $record) => in_array($record->status, ['new', 'reviewing']) && $record->student_id === null)
                    ->form([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date')
                            ->required()
                            ->default(now()),
                        Forms\Components\Textarea::make('notes')
                            ->label('Approval Notes')
                            ->rows(3),
                    ])
                    ->action(function (Enrollment $record, array $data) {
                        // Create Student record from enrollment data
                        $student = Student::create([
                            'student_name' => $record->student_name,
                            'date_of_birth' => $record->date_of_birth,
                            'grade_level' => $record->grade_level,
                            'mobile' => $record->mobile,
                            'email' => $record->email,
                            'parent_name' => $record->parent_name,
                            'parent_email' => $record->parent_email,
                            'parent_phone' => $record->parent_phone,
                            'address' => $record->address,
                            'emergency_contact' => $record->emergency_contact,
                            'status' => 'active',
                            'enrolled_at' => $data['start_date'],
                        ]);
                        
                        // Update enrollment with student_id and approved status
                        $record->update([
                            'student_id' => $student->id,
                            'status' => 'approved',
                            'start_date' => $data['start_date'],
                            'notes' => $data['notes'] ?? $record->notes,
                            'reviewed_at' => now(),
                            'reviewed_by' => Auth::id(),
                        ]);
                        
                        Notification::make()
                            ->success()
                            ->title('Enrollment approved!')
                            ->body("Student {$record->student_name} has been created and approved.")
                            ->send();
                    }),
                
                // Reject Action
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Enrollment $record) => in_array($record->status, ['new', 'reviewing']))
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Reason for Rejection')
                            ->required()
                            ->rows(3),
                    ])
                    ->requiresConfirmation()
                    ->action(function (Enrollment $record, array $data) {
                        $record->update([
                            'status' => 'rejected',
                            'rejection_reason' => $data['rejection_reason'],
                            'reviewed_at' => now(),
                            'reviewed_by' => Auth::id(),
                        ]);
                        
                        Notification::make()
                            ->warning()
                            ->title('Enrollment rejected')
                            ->body("Application for {$record->student_name} has been rejected.")
                            ->send();
                    }),
                
                // Activate Student Action
                Tables\Actions\Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-play')
                    ->color('primary')
                    ->visible(fn (Enrollment $record) => $record->status === 'approved')
                    ->requiresConfirmation()
                    ->action(function (Enrollment $record) {
                        $record->update([
                            'status' => 'active',
                        ]);
                        
                        Notification::make()
                            ->success()
                            ->title('Student activated!')
                            ->body("{$record->student_name} is now an active student.")
                            ->send();
                    }),
                
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('approve_bulk')
                        ->label('Approve Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if ($record->student_id === null) {
                                    // Create student
                                    $student = Student::create([
                                        'student_name' => $record->student_name,
                                        'date_of_birth' => $record->date_of_birth,
                                        'grade_level' => $record->grade_level,
                                        'mobile' => $record->mobile,
                                        'email' => $record->email,
                                        'parent_name' => $record->parent_name,
                                        'parent_email' => $record->parent_email,
                                        'parent_phone' => $record->parent_phone,
                                        'address' => $record->address,
                                        'emergency_contact' => $record->emergency_contact,
                                        'status' => 'active',
                                        'enrolled_at' => now(),
                                    ]);
                                    
                                    $record->update([
                                        'student_id' => $student->id,
                                        'status' => 'approved',
                                        'start_date' => now(),
                                        'reviewed_at' => now(),
                                        'reviewed_by' => Auth::id(),
                                    ]);
                                }
                            }
                            
                            Notification::make()
                                ->success()
                                ->title('Enrollments approved!')
                                ->body(count($records) . ' enrollments have been approved.')
                                ->send();
                        }),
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
            'index' => Pages\ListEnrollments::route('/'),
            'create' => Pages\CreateEnrollment::route('/create'),
            'view' => Pages\ViewEnrollment::route('/{record}'),
            'edit' => Pages\EditEnrollment::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'new')->count();
    }
    
    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}