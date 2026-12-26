<?php

namespace App\Filament\Pages;

use App\Models\Appointment;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use App\Models\AppointmentItem;
use Illuminate\Support\Facades\Log;

class AppointmentListing extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static ?string $navigationIcon   = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup  = 'Appointments';
    protected static ?string $navigationLabel  = 'Appointments';
    protected static ?string $slug             = 'appointments';
    protected static string  $view             = 'filament.pages.appointment-listing';

    public ?array $filters = [];

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\DatePicker::make('date')
                ->label('Appointment Date'),

            Forms\Components\Select::make('doctor_id')
                ->label('Doctor')
                ->relationship('doctor', 'name'),

            Forms\Components\Select::make('payment_status')
                ->label('Payment Status')
                ->options([
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                ]),
        ];
    }


    /** Default active tab */
    public string $activeTab = 'all';

    /**
     * Independent filters for each tab
     * q    => search term (name/mobile/UHID or #ID)
     * from => from date (YYYY-MM-DD)
     * to   => to date (YYYY-MM-DD)
     */
    public array $tabFilters = [
        'confirmed' => ['q' => '', 'from' => null, 'to' => null],
        'pending'   => ['q' => '', 'from' => null, 'to' => null],
        'upcoming'  => ['q' => '', 'from' => null, 'to' => null],
        'past'      => ['q' => '', 'from' => null, 'to' => null],
    ];

    /** (Optional) keep state in URL */
    protected $queryString = [
        'activeTab'   => ['except' => 'confirmed'],
        'tabFilters'  => [],
    ];

    /** Switch tabs from Blade */
    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    /** Reset filters per tab */
    public function resetTabFilters(?string $tab = null): void
    {
        $tab = $tab ?: $this->activeTab;
        $this->tabFilters[$tab] = ['q' => '', 'from' => null, 'to' => null];
    }

    /** Build the dynamic query based on active tab + that tab's filters */
    protected function buildQuery(): Builder
    {
        $now     = now();
        $today   = $now->toDateString();
        $nowTime = $now->format('H:i:s');

        $f = $this->tabFilters[$this->activeTab] ?? ['q' => null, 'from' => null, 'to' => null];

        return Appointment::query()
            ->with(['patient', 'lab', 'items', 'items.test', 'items.package'])
            ->with('firstItem') // load first item for date/time
            ->when($this->activeTab === 'pending', fn ($q) => $q->where('appointment_status', 'pending'))
            ->when($this->activeTab === 'confirmed', fn ($q) => $q->where('appointment_status', 'confirmed'))
            ->when($this->activeTab === 'upcoming', function ($q) use ($today, $nowTime) {
                $q->where('appointment_status', 'confirmed')
                  ->whereHas('items', function ($x) use ($today, $nowTime) {
                      $x->whereDate('preferred_date', '>', $today)
                        ->orWhere(function ($y) use ($today, $nowTime) {
                            $y->whereDate('preferred_date', '=', $today)
                              ->where('preferred_time', '>=', $nowTime);
                        });
                  });
            })
            ->when($this->activeTab === 'past', function ($q) use ($today, $nowTime) {
                $q->where('appointment_status', 'confirmed')
                  ->whereHas('items', function ($x) use ($today, $nowTime) {
                      $x->whereDate('preferred_date', '<', $today)
                        ->orWhere(function ($y) use ($today, $nowTime) {
                            $y->whereDate('preferred_date', '=', $today)
                              ->where('preferred_time', '<', $nowTime);
                        });
                  });
            })
            ->when(filled($f['q'] ?? null), function ($q) use ($f) {
                $term = trim((string) $f['q']);
                $q->where(function ($w) use ($term) {
                    $w->orWhere('id', $term);
                    $w->orWhereHas('patient', function ($p) use ($term) {
                        $p->where('name', 'like', "%{$term}%")
                          ->orWhere('mobile', 'like', "%{$term}%")
                          ->orWhere('uhid', 'like', "%{$term}%");
                    });
                });
            })
            ->when(filled($f['from'] ?? null), fn ($q) => $q->whereHas('items', fn($x) => $x->whereDate('preferred_date', '>=', $f['from'])))
            ->when(filled($f['to'] ?? null), fn ($q) => $q->whereHas('items', fn($x) => $x->whereDate('preferred_date', '<=', $f['to'])))
            ->orderBy(
                AppointmentItem::select('preferred_date')
                    ->whereColumn('appointment_items.appointment_id', 'appointments.id')
                    ->orderBy('preferred_date', 'asc')
                    ->limit(1)
            )
            ->orderBy(
                AppointmentItem::select('preferred_time')
                    ->whereColumn('appointment_items.appointment_id', 'appointments.id')
                    ->orderBy('preferred_date', 'asc')
                    ->orderBy('preferred_time', 'asc')
                    ->limit(1)
            );
    }


    /** Filament table using the dynamic query */
    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->buildQuery())
            ->columns([
                Tables\Columns\TextColumn::make('patient.uhid')
                    ->label('UHID')->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('patient_full_name')
                        ->label('Patient')
                        ->getStateUsing(function ($record) {
                                
                             return trim(
                                    ($record->patient?->first_name ?? '') . ' ' .
                                    ($record->patient?->middle_name ?? '') . ' ' .
                                    ($record->patient?->last_name ?? '')
                                );
                        })
                        ->searchable(
                            query: function ($query, $search) {
                                $query->whereHas('patient', function ($q) use ($search) {
                                    $q->where('first_name', 'like', "%{$search}%")
                                      ->orWhere('middle_name', 'like', "%{$search}%")
                                      ->orWhere('last_name', 'like', "%{$search}%")
                                      ->orWhere('mobile', 'like', "%{$search}%");
                                });
                            }
                        ),


                Tables\Columns\TextColumn::make('patient.mobile')
                    ->label('Mobile')->searchable(),

                 Tables\Columns\TextColumn::make('lab.name')
				    ->label('Lab')
				    ->searchable()
				    ->sortable(),
				    
                Tables\Columns\TextColumn::make('appointment_type')
                    ->label('Type')
                    ->badge()
                    ->toggleable()
                    ->searchable()
				    ->sortable(),

                // Tables\Columns\TextColumn::make('items_list')
                //     ->label('Tests / Packages')
                //     ->limit(50)
                //     ->sortable()
                //     ->searchable(),
                
                Tables\Columns\TextColumn::make('items_list')
                    ->label('Tests / Packages')
                    ->limit(50)
                    ->searchable(query: function ($query, string $search) {
                        $query->orWhereHas('items.test', function ($subQuery) use ($search) {
                            $subQuery->where('test_name', 'like', "%{$search}%");
                        });
                    }),

                Tables\Columns\TextColumn::make('total_price')
                    ->label('Amount')
                    ->toggleable()
                    ->sortable()
                    ->searchable()
                    ->money('INR', locale: 'en_IN'),

                Tables\Columns\TextColumn::make('appointment_status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'confirmed',
                        'danger'  => 'cancelled',
                    ]),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Payment')
                    ->badge()
                    ->toggleable()
                    ->colors([
                        'gray'    => 'pending',
                        'success' => 'paid',
                        'danger'  => 'failed',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Booked On (Created At)')
                    ->dateTime('d M Y, h:i A')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\TextColumn::make('appointment_schedule')
                    ->label('Scheduled Slot')
                    ->getStateUsing(function ($record) {
                        $slots = $record->items->map(function ($item) {
                            $date = $item->preferred_date ? \Carbon\Carbon::parse($item->preferred_date)->format('d M Y') : '';
                            $time = $item->preferred_time ? \Carbon\Carbon::parse($item->preferred_time)->format('h:i A') : '';
                            return trim($date . ($time ? ' (' . $time . ')' : ''));
                        })->filter()->unique()->join(', ');
                        return $slots ?: '-';
                    })
                    ->toggleable(),

                Tables\Columns\TextColumn::make('createdBy.name')
                    ->label('Created By')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('date')
                        ->form([
                            DatePicker::make('from'),
                            DatePicker::make('until'),
                        ])
                        ->query(function ($query, array $data) {
                            return $query
                                ->when($data['from'], fn($q, $date) =>
                                    $q->whereHas('items', fn($x) =>
                                        $x->whereDate('preferred_date', '>=', $date)
                                    )
                                )
                                ->when($data['until'], fn($q, $date) =>
                                    $q->whereHas('items', fn($x) =>
                                        $x->whereDate('preferred_date', '<=', $date)
                                    )
                                );
                        }),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'paid' => 'Paid',
                        'failed' => 'failed',
                        'pending' => 'pending',
                        'expired' => 'expired',
                    ]),

                Tables\Filters\SelectFilter::make('appointment_status')
                    ->label('Appointment Status')
                    ->options([
                        'confirmed' => 'confirmed',
                        'cancelled' => 'cancelled',
                        'pending' => 'pending',
                    ]),
	            ])
	             ->actions([
                    EditAction::make()
                        ->form([
                            Forms\Components\Select::make('appointment_status')
                                ->label('Appointment Status')
                                ->options([
                                    'pending'   => 'Pending',
                                    'confirmed' => 'Confirmed',
                                    'cancelled' => 'Cancelled',
                                ])
                            ->required(),

                            Forms\Components\Select::make('payment_status')
                                ->label('Payment Status')
                                ->options([
                                    'pending' => 'Pending',
                                    'paid'    => 'Paid',
                                    'failed'  => 'Failed',
                                    'expired' => 'Expired',
                                ])
                            ->required(),
                        ]),
                    
                        Tables\Actions\Action::make('view')
                            ->label('View')
                            ->icon('heroicon-o-eye')
                            ->url(fn ($record) => url('/admin/appointment-view/' . $record->id)),

                        Tables\Actions\Action::make('rebook_send_link')
                            ->label('Rebook & Send Link')
                            ->icon('heroicon-o-arrow-path')
                            ->color('warning')
                            ->visible(fn ($record) => $record->payment_method === 'pay_now' && 
                                ($record->payment_status === 'failed' || $record->payment_status === 'expired' || $record->appointment_status === 'cancelled')
                            )
                            ->requiresConfirmation()
                            ->action(function ($record) {
                                try {
                                    $meta = \App\Services\PaymentService::createPaymentLink($record, validMinutes: 30);
                                    
                                    $record->payment_link = $meta['link'];
                                    $record->payment_link_expires_at = $meta['expires_at'];
                                    $record->payment_status = 'pending';
                                    $record->appointment_status = 'pending';
                                    $record->save();

                                    \App\Services\AppointmentEmailService::sendPaymentLinkEmail($record);

                                    \App\Jobs\CancelExpiredAppointmentJob::dispatch($record)->delay(now()->addMinutes(30));

                                    \Filament\Notifications\Notification::make()
                                        ->title('Success')
                                        ->body('Appointment rebooked and new payment link sent successfully!')
                                        ->success()
                                        ->send();
                                } catch (\Throwable $e) {
                                    \Filament\Notifications\Notification::make()
                                        ->title('Error')
                                        ->body('Failed to rebook: ' . $e->getMessage())
                                        ->danger()
                                        ->send();
                                }
                            }),
    
                    DeleteAction::make(),
                ])         
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(25)
            ->striped();
    }	    
}
