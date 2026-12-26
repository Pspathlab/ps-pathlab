<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportResource\Pages;
use App\Models\BookingTest;
use App\Models\BookingTestItem;
use App\Models\Department;
use App\Models\SubDepartment;
use App\Models\Report;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\DateRangeFilter;
use Filament\Tables\Filters\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Filament\Tables\Actions\EditAction;
use Filament\Forms;
use Filament\Tables\Columns\SelectColumn;
use Illuminate\Support\Str;
use setasign\Fpdi\Fpdi;
use setasign\Fpdi\PdfReader;
use setasign\Fpdi\Tcpdf\Fpdi as TcpdfFpdi;
use App\Models\ReportHeader;
use Carbon\Carbon;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;
    protected static ?string $navigationIcon = 'heroicon-o-adjustments-vertical';
    protected static ?string $navigationGroup = 'Booking Management';
    protected static ?string $navigationLabel = 'Test Acknowledge';

    public static function getEloquentQuery(): Builder
    {      
        return Report::query();
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->contentFooter(view('filament.custom.report-table-style'))
            ->columns([
                TextColumn::make('serial')
                    ->label('S.No.')
                    ->getStateUsing(fn ($record, $rowLoop, $livewire) =>
                        ((int) $livewire->getTableRecordsPerPage() * ((int) $livewire->getTablePage() - 1)) + $rowLoop->iteration
                    )
                    ->sortable(false)
                    ->alignCenter(),
                TextColumn::make('uhid')
                    ->label('UHID')
                    ->searchable()
                    ->fontFamily('mono')
                    ->weight('semibold'),
                TextColumn::make('order_id')
                    ->label('Booking ID')
                    ->searchable()
                    ->fontFamily('mono')
                    ->weight('medium'),
                TextColumn::make('patient_name')
                    ->label('Patient Name')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('patient_info')
                    ->label('Age / Gender')
                    ->getStateUsing(function ($record) {
                        return $record->age . ' / ' . ucfirst($record->gender);
                    }),

                TextColumn::make('mobile')
                    ->label('Mobile')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextColumn::make('lab_name')
                    ->label('Lab')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('test_name')
                    ->label('Test Name')
                    ->searchable()
                    ->weight('medium'),
                TextColumn::make('department_name')
                    ->label('Department')
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('sub_department_name')
                    ->label('Sub Department')
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('sample_type')
                    ->label('Sample Type')
                    ->toggleable(isToggledHiddenByDefault: false),
                Tables\Columns\TextInputColumn::make('barcode')
                    ->label('Barcode')
                    ->placeholder('Enter barcode')
                    ->rules(['nullable', 'max:100'])
                    ->disabled(fn($record) => !empty($record->barcode)) // Disable if barcode already exists
                     ->extraAttributes([
                        'style' => 'width: 90px; padding: 2px 4px; font-size: 12px; text-align: center; min-width: 8rem;',
                    ])
                    ->updateStateUsing(function ($record, $state) {
                        // Only generate a barcode if the field is empty
                        if (empty($state)) {
                            $prefix = Carbon::now()->format('ym'); // e.g. 2510

                            // Find the latest barcode from BOTH tables
                            $lastBarcodeBookingTest = DB::table('booking_tests')
                                ->where('barcode', 'like', $prefix . '%')
                                ->orderBy('barcode', 'desc')
                                ->value('barcode');
                          
                            $lastBarcodeBookingItem = DB::table('booking_test_items')
                                ->where('barcode', 'like', $prefix . '%')
                                ->orderBy('barcode', 'desc')
                                ->value('barcode');

                            // Pick the higher of the two
                            $lastBarcode = collect([$lastBarcodeBookingTest, $lastBarcodeBookingItem])
                                ->filter()
                                ->sortDesc()
                                ->first();

                            $lastNumber = $lastBarcode ? intval(substr($lastBarcode, 4)) : 0;

                            // Generate new barcode in YYMM#### format
                            $newBarcode = $prefix . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
                            $state = $newBarcode;
                        }

                        // Save to appropriate table
                        if ($record->type === 'test') {
                            BookingTest::where('id', $record->record_id)->update(['barcode' => $state]);
                        } else {
                            BookingTestItem::where('id', $record->record_id)->update(['barcode' => $state]);
                        }

                        return $state;
                    }),
  
                BadgeColumn::make('test_status')
                    ->label('Test Status')
                    ->colors([
                        'gray'    => 'Pending',
                        'info'    => 'Acknowledged',
                        'warning' => 'Lab Receiving',
                        'primary' => 'Department Receiving',
                        'success' => 'Processing Start',
                        'success' => 'Approved',
                    ])
                    ->formatStateUsing(fn($state) => $state)
                    ->extraAttributes(fn($record) => [
                        'class' => 'status-cell status-' . Str::slug($record->test_status ?? 'unknown'),
                    ]),

                BadgeColumn::make('sample_status')
                    ->label('Sample Status')
                    ->colors([
                        'gray' => 'Not Collected',
                        'info' => 'Collected',
                        'warning' => 'Re-Collection',
                    ])
                    ->formatStateUsing(fn($state) => $state),

                TextColumn::make('created_at')
                    ->label('Booking On')
                    ->dateTime('d-M-Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
        ->bulkActions([
            Tables\Actions\BulkAction::make('update_test_status')
                ->label('Update Test Status')
                ->icon('heroicon-o-adjustments-horizontal')
                ->color('primary')
                ->form(function ($records) {
                    $order = [
                        'Pending' => 1,
                        'Acknowledged' => 2,
                        'Lab Receiving' => 3,
                        'Department Receiving' => 4,
                        'Processing Start' => 5,
                        //'Approved' => 6,                   
                     ];

                    $currentStatuses = $records->map(fn($r) => $r->test_status ?? 'Pending')
                        ->unique()
                        ->values()
                        ->all();

                    if (count($currentStatuses) !== 1) {
                        return [
                            Forms\Components\Select::make('test_status')
                                ->label('Select Next Status')
                                ->options([])
                                ->disabled()
                                ->helperText('Select records that share the same current Test Status.'),
                        ];
                    }

                    $current = $currentStatuses[0];
                    $currentIndex = $order[$current] ?? null;
                    $allowed = [];

                    if ($currentIndex !== null) {
                      
                        $nextIndex = $currentIndex + 1;
                        foreach ($order as $status => $idx) {
                            if ($idx === $nextIndex) {
                                $allowed[$status] = $status;
                                break;
                            }
                        }

                        // De-Acknowledge (backward move)
                        if ($current !== 'Processing Start' && $current !== 'Pending') {
                            $allowed['Pending'] = 'De-Acknowledge';
                        }
                    }

                    if (empty($allowed)) {
                        return [
                            Forms\Components\View::make('filament.custom.status-stepper')
                                ->viewData(['currentStatus' => $current]),
                            Forms\Components\Select::make('test_status')
                                ->label('Select Next Status')
                                ->options([])
                                ->disabled()
                                ->helperText("No next status available from '{$current}'."),
                        ];
                    }

                    return [
                        Forms\Components\View::make('filament.custom.status-stepper')
                            ->viewData(['currentStatus' => $current]),
                        Forms\Components\Select::make('test_status')
                            ->label('Select Status Update')
                            ->options($allowed)
                            ->required(),
                    ];
                })
                ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data) {
                    $order = [
                        'Pending' => 1,
                        'Acknowledged' => 2,
                        'Lab Receiving' => 3,
                        'Department Receiving' => 4,
                        'Processing Start' => 5,
                        'Approved' => 6,
                    ];

                    $chosen = $data['test_status'] ?? null;

                    if (! $chosen) {
                        \Filament\Notifications\Notification::make()
                            ->title('No status chosen')
                            ->warning()
                            ->send();
                        return;
                    }

                    $updated = 0;
                    $skipped = 0;

                    foreach ($records as $record) {
                        $model = $record->type === 'test'
                            ? \App\Models\BookingTest::find($record->record_id)
                            : \App\Models\BookingTestItem::find($record->record_id);

                        if (! $model) {
                            $skipped++;
                            continue;
                        }
                 
                        $current = $model->test_status ?? 'Pending';
                        if (
                            isset($order[$chosen], $order[$current]) &&
                            $order[$chosen] === $order[$current] + 1
                        ) {
                            
                           // 🔹 Auto-generate barcode when moving from Pending → Acknowledged
                        if ($current === 'Pending' && $chosen === 'Acknowledged') {
                          
                            if (blank($model->barcode)) {
                                $prefix = now()->format('ym'); // e.g., 2510 for Oct 2025

                                $lastBarcodeBookingTest = \App\Models\BookingTest::where('barcode', 'like', $prefix . '%')
                                    ->orderBy('barcode', 'desc')
                                    ->value('barcode');

                                $lastBarcodeBookingItem = \App\Models\BookingTestItem::where('barcode', 'like', $prefix . '%')
                                    ->orderBy('barcode', 'desc')
                                    ->value('barcode');

                                $lastBarcode = collect([$lastBarcodeBookingTest, $lastBarcodeBookingItem])
                                    ->filter()
                                    ->sortDesc()
                                    ->first();

                                $lastNumber = $lastBarcode ? intval(substr($lastBarcode, 4)) : 0;
                                $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

                                // 🔹 Generate new globally unique barcode
                                $model->barcode = $prefix . $nextNumber; // e.g., 25100001
                            }
                        }


                            $model->test_status = $chosen;
                            $model->sample_status = $chosen === 'Pending' ? 'Not Collected' : 'Collected';
                            $model->save();

                            // resolve booking id (works for both booking_tests and booking_test_items)
                            $bookingId = $model->booking_id ?? (\App\Models\BookingTest::find($model->booking_test_id)?->booking_id);

                            // create log (booking_id can be null safely after migration)
                            \App\Models\TestStatusLog::create([
                                'booking_id' => $bookingId,
                                'booking_test_id' => $model instanceof \App\Models\BookingTest ? $model->id : null,
                                'booking_test_item_id' => $model instanceof \App\Models\BookingTestItem ? $model->id : null,
                                'status' => $chosen,
                                'updated_by' => auth()->id(),
                            ]);

                            $updated++;
                        }

                        // 🔹 Backward move (De-Acknowledge)
                        elseif ($chosen === 'Pending' && $order[$current] < $order['Processing Start']) {
                            $model->update([
                                'test_status' => 'Pending',
                                'sample_status' => 'Not Collected',
                            ]);

                            // 🔸 Resolve booking_id safely
                            $bookingId = $model->booking_id ?? (\App\Models\BookingTest::find($model->booking_test_id)?->booking_id);

                            // 🔸 Create test_status_logs record
                            \App\Models\TestStatusLog::create([
                                'booking_id' => $bookingId,
                                'booking_test_id' => $model instanceof \App\Models\BookingTest ? $model->id : null,
                                'booking_test_item_id' => $model instanceof \App\Models\BookingTestItem ? $model->id : null,
                                'status' => 'De-Acknowledge',
                                'updated_by' => auth()->id(),
                            ]);
                            $updated++;
                        } else {
                            $skipped++;
                        }
                    }

                    if ($updated > 0) {
                        \Filament\Notifications\Notification::make()
                            ->title("Updated {$updated} record(s)")
                            ->success()
                            ->send();
                    }

                    if ($skipped > 0) {
                        \Filament\Notifications\Notification::make()
                            ->title("Skipped {$skipped} record(s)")
                            ->body('Some records were not eligible for the chosen transition.')
                            ->warning()
                            ->send();
                    }
                }),

            Tables\Actions\BulkAction::make('bulk_upload_reports')
                ->label('Bulk Upload Document')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('primary')
                ->modalHeading('Bulk Upload Document for Selected Tests')
                ->modalWidth('2xl')
                ->modalSubmitAction(function ($action, $records) {
                    $ineligibleRecords = $records->filter(fn($r) => !in_array($r->test_status, ['Processing Start', 'Approved']));
                    if ($ineligibleRecords->isNotEmpty()) {
                        return false;
                    }
                    return null;
                })
                ->form(function (\Illuminate\Database\Eloquent\Collection $records) {
                    $ineligibleRecords = $records->filter(fn($r) => !in_array($r->test_status, ['Processing Start', 'Approved']));
                    $eligibleRecords = $records->filter(fn($r) => in_array($r->test_status, ['Processing Start', 'Approved']));

                    if ($ineligibleRecords->isNotEmpty()) {
                        $ineligibleListHtml = '<ul class="list-disc list-inside mt-2 space-y-1 text-xs text-rose-700 dark:text-rose-300">';
                        foreach ($ineligibleRecords->take(6) as $ineligible) {
                            $ineligibleListHtml .= '<li><strong>' . htmlspecialchars($ineligible->test_name) . '</strong> (UHID: ' . htmlspecialchars($ineligible->uhid) . ', Current Status: <span class="underline font-semibold">' . htmlspecialchars($ineligible->test_status ?? 'Pending') . '</span>)</li>';
                        }
                        if ($ineligibleRecords->count() > 6) {
                            $ineligibleListHtml .= '<li><em>... and ' . ($ineligibleRecords->count() - 6) . ' more</em></li>';
                        }
                        $ineligibleListHtml .= '</ul>';

                        return [
                            Forms\Components\Placeholder::make('not_eligible_warning')
                                ->label('')
                                ->content(new \Illuminate\Support\HtmlString("
                                    <div class='p-4 bg-rose-50 dark:bg-rose-950/40 rounded-xl border-2 border-rose-400 dark:border-rose-700 text-rose-900 dark:text-rose-200 text-sm space-y-3'>
                                        <div class='flex items-center gap-2 font-bold text-base text-rose-700 dark:text-rose-300'>
                                            <svg class='w-6 h-6 inline text-rose-600 shrink-0' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'></path></svg>
                                            Bulk Upload Disabled: Complete 5 Test Status Steps First
                                        </div>
                                        <p>Document upload is <strong>disabled</strong> because <strong>{$ineligibleRecords->count()} of {$records->count()}</strong> selected test(s) have not completed the 5-step test status progression:</p>
                                        {$ineligibleListHtml}
                                        <div class='text-xs bg-rose-100 dark:bg-rose-900/60 p-3 rounded-lg border border-rose-300 dark:border-rose-700 font-medium space-y-1'>
                                            <div class='font-bold text-rose-800 dark:text-rose-200'>Required Progression:</div>
                                            <div>1. Pending &rarr; 2. Acknowledged &rarr; 3. Lab Receiving &rarr; 4. Department Receiving &rarr; <strong>5. Processing Start</strong></div>
                                            <div class='text-gray-600 dark:text-gray-300 text-[11px] pt-1'>Please use <strong>Update Test Status</strong> to complete these steps up to <em>Processing Start</em>. Bulk Upload will then automatically become enabled.</div>
                                        </div>
                                    </div>
                                ")),
                        ];
                    }

                    $uniqueUHIDs = $eligibleRecords->pluck('uhid')->filter()->unique()->values()->all();
                    $uniqueBookings = $eligibleRecords->pluck('order_id')->filter()->unique()->values()->all();
                    $testList = $eligibleRecords->map(fn($r) => "{$r->test_name} (UHID: {$r->uhid}, Booking: {$r->order_id}) [{$r->test_status}]")->take(8)->all();
                    $hasMore = $eligibleRecords->count() > 8;

                    $uhidsText = implode(', ', array_slice($uniqueUHIDs, 0, 4)) . (count($uniqueUHIDs) > 4 ? '...' : '');
                    $bookingsText = implode(', ', array_slice($uniqueBookings, 0, 4)) . (count($uniqueBookings) > 4 ? '...' : '');
                    $testListHtml = '<ul class="list-disc list-inside mt-1 space-y-0.5 text-xs text-gray-600 dark:text-gray-300">';
                    foreach ($testList as $t) {
                        $testListHtml .= '<li>' . htmlspecialchars($t) . '</li>';
                    }
                    if ($hasMore) {
                        $testListHtml .= '<li><em>... and ' . ($eligibleRecords->count() - 8) . ' more test(s)</em></li>';
                    }
                    $testListHtml .= '</ul>';

                    return [
                        Forms\Components\Placeholder::make('selected_summary')
                            ->label('Selected Test Records (Ready for Upload)')
                            ->content(new \Illuminate\Support\HtmlString("
                                <div class='p-3.5 bg-primary-50 dark:bg-primary-950/40 rounded-xl border border-primary-200 dark:border-primary-800 text-sm space-y-2'>
                                    <div class='flex flex-wrap items-center justify-between gap-2'>
                                        <span class='font-bold text-primary-700 dark:text-primary-300 text-base'>
                                            {$eligibleRecords->count()} Test Record(s) Ready
                                        </span>
                                        <span class='text-xs px-2.5 py-0.5 bg-primary-100 dark:bg-primary-900 text-primary-800 dark:text-primary-200 rounded-full font-semibold'>
                                            " . count($uniqueBookings) . " Booking(s) | " . count($uniqueUHIDs) . " Patient(s)
                                        </span>
                                    </div>
                                    <div class='text-xs text-gray-600 dark:text-gray-300 flex flex-wrap gap-x-4 gap-y-1'>
                                        <span><strong>UHID(s):</strong> {$uhidsText}</span>
                                        <span><strong>Booking ID(s):</strong> {$bookingsText}</span>
                                    </div>
                                    <div class='pt-2 border-t border-primary-100 dark:border-primary-900/50'>
                                        <span class='text-xs font-semibold text-gray-700 dark:text-gray-300'>Target Tests:</span>
                                        {$testListHtml}
                                    </div>
                                </div>
                            ")),

                        Forms\Components\FileUpload::make('report_files')
                            ->label('Common Report Document(s) (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('reports')
                            ->maxSize(10240)
                            ->multiple()
                            ->reorderable()
                            ->openable()
                            ->downloadable()
                            ->required()
                            ->helperText('Upload a common PDF report file (or multiple pages to merge). It will be attached to all ' . $eligibleRecords->count() . ' selected test record(s).'),

                        Forms\Components\Textarea::make('remark')
                            ->label('Remark / Note')
                            ->rows(2)
                            ->placeholder('Add optional remark for all selected test records...'),
                    ];
                })
                ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data) {
                    $ineligibleRecords = $records->filter(fn($r) => !in_array($r->test_status, ['Processing Start', 'Approved']));
                    $eligibleRecords = $records->filter(fn($r) => in_array($r->test_status, ['Processing Start', 'Approved']));

                    if ($ineligibleRecords->isNotEmpty() || $eligibleRecords->isEmpty()) {
                        \Filament\Notifications\Notification::make()
                            ->title('Upload blocked: Complete 5 test status steps first.')
                            ->body('All selected tests must complete the 5 status steps (reach Processing Start) before uploading documents.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $uploadedFiles = $data['report_files'] ?? [];
                    if (empty($uploadedFiles)) {
                        \Filament\Notifications\Notification::make()
                            ->title('Please select at least one PDF report document.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $autoApprove = false;
                    $remark = $data['remark'] ?? null;

                    $byLab = $eligibleRecords->groupBy(function ($rec) {
                        return $rec->lab_center_id ?? (\DB::table('bookings')->where('id', $rec->booking_id)->value('lab_center_id') ?? 0);
                    });

                    $updated = 0;
                    foreach ($byLab as $labId => $labRecords) {
                        $reportFileName = self::processUploadedReportFiles($uploadedFiles, $labId > 0 ? (int)$labId : null);
                        foreach ($labRecords as $rec) {
                            $success = self::updateTestRecordReport(
                                $rec->record_id,
                                $rec->type,
                                $reportFileName,
                                $remark,
                                $autoApprove
                            );
                            if ($success) $updated++;
                        }
                    }

                    \Filament\Notifications\Notification::make()
                        ->title("Successfully uploaded document for {$updated} test record(s).")
                        ->body("Document attached to selected tests. Ready for Report Approval.")
                        ->success()
                        ->send();
                }),
                
        
Tables\Actions\BulkAction::make('mark_recollection_required')
    ->label('Re-Collection')
    ->icon('heroicon-o-arrow-path')
    ->color('danger')
    ->requiresConfirmation()
    ->modalHeading('Confirm Re-Collection')
    ->form([
        Forms\Components\Textarea::make('remark')
            ->label('Remark')
            ->rows(3)
            ->placeholder('Enter reason for re-collection...')
            ->required(),
    ])
    ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data) {
        $updated = 0;
        $skipped = 0;

        foreach ($records as $record) {
            $model = $record->type === 'test'
                ? \App\Models\BookingTest::find($record->record_id)
                : \App\Models\BookingTestItem::find($record->record_id);

            if (! $model) {
                $skipped++;
                continue;
            }

            // 🚫 Disable Re-Collection if test is already Approved
            if ($model->test_status === 'Approved') {
                $skipped++;
                continue;
            }

            // ✅ Only update if current status is "Collected"
            if ($model->sample_status === 'Collected') {
                $model->update([
                    'sample_status' => 'Re-Collection',
                    'test_status'   => 'Pending',
                    'barcode'       => null,
                    'first_printed_by'   => null,
                    'first_printed_at'   => null,
                ]);

                // 🧾 Save Re-Collection log
                \App\Models\RecollectionLog::create([
                    'booking_test_id' => $model instanceof \App\Models\BookingTest ? $model->id : null,
                    'booking_test_item_id' => $model instanceof \App\Models\BookingTestItem ? $model->id : null,
                    'user_id' => auth()->id(),
                    'remark' => $data['remark'] ?? null,
                    'recollected_at' => now(),
                ]);

                $updated++;
            } else {
                $skipped++;
            }
        }

        if ($updated > 0) {
            \Filament\Notifications\Notification::make()
                ->title("{$updated} record(s) marked for Re-Collection")
                ->body('Status updated, barcode cleared, and log recorded with date/time and remark.')
                ->success()
                ->send();
        }

        if ($skipped > 0) {
            \Filament\Notifications\Notification::make()
                ->title("{$skipped} record(s) skipped")
                ->body('Only records with "Collected" sample status and not "Approved" test status were updated.')
                ->warning()
                ->send();
        }
    }),


                // 🆕 New bulk action for Priority
                Tables\Actions\BulkAction::make('update_priority')
                    ->label('Update Priority')
                    ->icon('heroicon-o-bolt')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('priority')
                            ->label('Select Priority')
                            ->options([
                                'Normal' => 'Normal',
                                'Urgent' => 'Urgent',
                            ])
                            ->required(),
                    ])
                    ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data) {
                        $updated = 0;

                        foreach ($records as $record) {
                            $model = $record->type === 'test'
                                ? \App\Models\BookingTest::find($record->record_id)
                                : \App\Models\BookingTestItem::find($record->record_id);

                            if (! $model) continue;

                            $model->priority = $data['priority'];
                            $model->save();
                            $updated++;
                        }

                        if ($updated > 0) {
                            \Filament\Notifications\Notification::make()
                                ->title("Updated {$updated} record(s) priority to {$data['priority']}")
                                ->success()
                                ->send();
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('No records were updated.')
                                ->warning()
                                ->send();
                        }
                }),
                // 🆕 New bulk action for Print Barcodes
                Tables\Actions\BulkAction::make('print_barcodes')
                    ->label('Print Barcodes')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Print Barcodes')
                    ->modalDescription('Generate a printable PDF with barcode labels for selected tests.')
                    ->action(function (\Illuminate\Database\Eloquent\Collection $records) {
                        $labels = collect();

                        foreach ($records as $record) {
                            $model = $record->type === 'test'
                                ? \App\Models\BookingTest::find($record->record_id)
                                : \App\Models\BookingTestItem::find($record->record_id);

                            if (! $model || blank($model->barcode)) continue;

                            // Get booking and patient properly
                            if ($record->type === 'test') {
                                $booking = \App\Models\Booking::find($model->booking_id);
                            } else {
                                // If package test (BookingTestItem), get booking via parent BookingTest
                                $parentBookingTest = \App\Models\BookingTest::find($model->booking_test_id);
                                $booking = $parentBookingTest ? \App\Models\Booking::find($parentBookingTest->booking_id) : null;
                            }
                            $patient = $booking ? $booking->patient : null;

                            //  Fetch test name using test_id
                            $testName = null;
                            if (!empty($model->test_id)) {
                                $test = \App\Models\Test::find($model->test_id);
                                $testName = $test?->test_name ?? '-';
                            } else {
                                $testName = $model->test_name ?? '-';
                            }

                            $labels->push([
                                'barcode' => $model->barcode,
                                'test_name' => $testName,
                                'patient_name' => $patient->name ?? 'Unknown',
                                'age' => $patient->age ?? '-',
                                'gender' => $patient->gender ?? '-',
                            ]);
                        }

                        if ($labels->isEmpty()) {
                            \Filament\Notifications\Notification::make()
                                ->title('No barcodes to print')
                                ->body('Ensure selected records have barcodes generated.')
                                ->warning()
                                ->send();
                            return;
                        }

                        //  Generate styled PDF
                        $pdf = new \FPDF('P', 'mm', 'A4');
                        $pdf->AddPage();

                        $x = 10; $y = 10;
                        $labelWidth = 95;
                        $labelHeight = 35;
                        $count = 0;

                        foreach ($labels as $label) {
                            $col = $count % 2;
                            $row = floor($count / 2) % 13;
                            $x = 10 + ($col * ($labelWidth + 5));
                            $y = 10 + ($row * ($labelHeight + 3));

                            if ($count > 0 && $count % 26 === 0) {
                                $pdf->AddPage();
                            }

                            $pdf->SetDrawColor(180, 180, 180);
                            $pdf->Rect($x, $y, $labelWidth, $labelHeight);

                            $pdf->SetFont('Arial', 'B', 10);
                            $pdf->SetXY($x + 3, $y + 3);
                            $pdf->Cell(0, 5, mb_substr("{$label['patient_name']}", 0, 30), 0, 1);

                            $pdf->SetFont('Arial', '', 9);
                            $pdf->SetX($x + 3);
                            $pdf->Cell(0, 5, "Age: {$label['age']} | {$label['gender']}", 0, 1);

                            $pdf->SetX($x + 3);
                            $pdf->Cell(0, 5, "Test: " . mb_substr($label['test_name'], 0, 35), 0, 1);

                            $barcodeFile = storage_path("app/barcodes/{$label['barcode']}.png");
                            if (!file_exists($barcodeFile)) {
                                if (!file_exists(dirname($barcodeFile))) {
                                    mkdir(dirname($barcodeFile), 0777, true);
                                }
                                $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
                                file_put_contents($barcodeFile, $generator->getBarcode($label['barcode'], $generator::TYPE_CODE_128));
                            }

                            $pdf->Image($barcodeFile, $x + 3, $y + 17, 45, 10);
                            $pdf->SetXY($x + 3, $y + 28);
                            $pdf->SetFont('Arial', 'B', 9);
                            $pdf->Cell(0, 5, "{$label['barcode']}", 0, 1);

                            $count++;
                        }

                        $filePath = storage_path('app/public/barcodes.pdf');
                        $pdf->Output($filePath, 'F');

                        return response()->download($filePath);
                }),

        Tables\Actions\BulkAction::make('reportApproval')
            ->label('Report Approval')
            ->icon('heroicon-o-check-badge')
            ->color('success')
            ->requiresConfirmation(false)
            ->form(function (\Illuminate\Database\Eloquent\Collection $records) {
            static $notified = false;

            if ($records->count() !== 1) {
                if (! $notified) {
                    $notified = true;
                    \Filament\Notifications\Notification::make()
                        ->title('Please select exactly one test record.')
                        ->danger()
                        ->send();
                }
                return [];
            }

            $record = $records->first();

            $model = $record->type === 'test'
                ? \App\Models\BookingTest::find($record->record_id)
                : \App\Models\BookingTestItem::find($record->record_id);

            $currentStatus = $model?->report_status ?? 'Approved';
            $rawFile = $model?->report_file ?? $record->report_file;

            return [
                Forms\Components\View::make('filament.custom.report-preview')
                    ->viewData([
                        'reportFile' => $rawFile,
                        'record' => $record,
                        'model' => $model,
                    ]),

                Forms\Components\Radio::make('approval_status')
                    ->label('Select Approval Action')
                    ->options([
                        'Approved' => 'Approve Report (Make Available in Print Report)',
                        'Hold' => 'Hold Report',
                    ])
                    ->default($currentStatus === 'Approved' ? 'Approved' : ($currentStatus === 'Hold' ? 'Hold' : 'Approved'))
                    ->inline(false)
                    ->reactive()
                    ->required(),

                Forms\Components\Textarea::make('remark')
                    ->label('Remark (required if Hold)')
                    ->visible(fn($get) => $get('approval_status') === 'Hold')
                    ->required(fn($get) => $get('approval_status') === 'Hold')
                    ->rows(2)
                    ->maxLength(500),
            ];
        })
        ->action(function (\Illuminate\Database\Eloquent\Collection $records, array $data) {

            if ($records->count() !== 1) {
                \Filament\Notifications\Notification::make()
                    ->title('Please select exactly one test record.')
                    ->danger()
                    ->send();
                return;
            }

            $approval = $data['approval_status'];
            $remark   = $data['remark'] ?? null;
            $updated  = 0;

            foreach ($records as $record) {
                $model = $record->type === 'test'
                    ? \App\Models\BookingTest::find($record->record_id)
                    : \App\Models\BookingTestItem::find($record->record_id);

                if (! $model) continue;

                $bookingId = $model->booking_id ?? (\App\Models\BookingTest::find($model->booking_test_id)?->booking_id);

                // ✅ Always store in logs (multiple entries allowed)
                \App\Models\ReportApprovalLog::create([
                    'booking_id' => $bookingId,
                    'booking_test_id' => $model instanceof \App\Models\BookingTest ? $model->id : null,
                    'booking_test_item_id' => $model instanceof \App\Models\BookingTestItem ? $model->id : null,
                    'status' => $approval,
                    'remark' => $remark,
                    'approved_by' => auth()->id(),
                ]);

                // ✅ Update current model status
                $model->report_status = $approval;
                $model->report_approved_by = auth()->id();
                $model->report_approved_at = now();
                $model->save();

                if ($approval === 'Approved') {
                    $model->test_status = 'Approved';
                    $model->save();

                    // ✅ Log test status
                    \App\Models\TestStatusLog::create([
                        'booking_id' => $bookingId,
                        'booking_test_id' => $model instanceof \App\Models\BookingTest ? $model->id : null,
                        'booking_test_item_id' => $model instanceof \App\Models\BookingTestItem ? $model->id : null,
                        'status' => 'Approved',
                        'updated_by' => auth()->id(),
                    ]);
                }

                if ($approval === 'Hold') {
                    // ✅ When hold — change test status to Processing Start
                    $model->test_status = 'Hold';
                    $model->save();

                    \App\Models\TestStatusLog::create([
                        'booking_id' => $bookingId,
                        'booking_test_id' => $model instanceof \App\Models\BookingTest ? $model->id : null,
                        'booking_test_item_id' => $model instanceof \App\Models\BookingTestItem ? $model->id : null,
                        'status' => 'Hold',
                        'updated_by' => auth()->id(),
                    ]);
                }

                $updated++;
            }

            if ($updated > 0) {
                \Filament\Notifications\Notification::make()
                    ->title("✅ {$updated} report(s) marked as '{$approval}'")
                    ->success()
                    ->send();
            }
        })
        ->deselectRecordsAfterCompletion(),

                ])

                ->recordClasses(function ($record) {
                    if ($record->priority === 'Urgent') {
                        return 'bg-red-500 text-white font-semibold';
                    }

                    return match ($record->test_status) {
                        'Department Receiving' => 'bg-[#9FE2BF] text-black',
                        'Acknowledged'          => 'bg-[rgb(150_188_255_/_68%)] text-black',
                        'Lab Receiving'         => 'bg-[rgb(100_237_200)] text-black',
                        'Processing Start'      => 'bg-[rgb(115_243_124_/_73%)] text-black',
                        'Approved'              => 'bg-[#00cc66] text-black',
                        'Hold'                  => 'bg-[#ffff00] text-black',
                        default                 => 'bg-[#D1D0CE] text-black',
                    };
                })

                ->filters([
                    // 📅 Date Range Filter
                    Tables\Filters\Filter::make('created_at')
                        ->label('Date Range')
                        ->form([
                            \Filament\Forms\Components\DatePicker::make('from')->label('From Date'),
                            \Filament\Forms\Components\DatePicker::make('to')->label('To Date'),
                        ])
                        ->query(function (Builder $query, array $data): Builder {
                            return $query
                                ->when($data['from'], fn($q) => $q->whereDate('created_at', '>=', $data['from']))
                                ->when($data['to'], fn($q) => $q->whereDate('created_at', '<=', $data['to']));
                        }),


                    // 🧪 Test Status
                    SelectFilter::make('test_status')
                        ->options([
                            'Pending' => 'Pending',
                            'Acknowledged' => 'Acknowledged',
                            'Lab Receiving' => 'Lab Receiving',
                            'Department Receiving' => 'Department Receiving',
                            'Processing Start' => 'Processing Start',
                            'Hold' => 'Hold',
                            'Approved' => 'Approved',
                        ])
                        ->label('Test Status'),


                    // 🧫 Sample Status
                    SelectFilter::make('sample_status')
                        ->options([
                            'Not Collected' => 'Not Collected',
                            'Collected' => 'Collected',
                            'Re-Collection' => 'Re-Collection',
                        ])
                        ->label('Sample Status'),

                    // 🚨 Priority
                    SelectFilter::make('priority')
                        ->options([
                            'Normal' => 'Normal',
                            'Urgent' => 'Urgent',
                        ])
                        ->label('Priority'),

                        // 🏥 Department
                    SelectFilter::make('department_name')
                        ->label('Department')
                        ->options(fn() => Department::whereNotNull('name')->pluck('name', 'name')->toArray()),

                ])
                ->actions([
                    Tables\Actions\Action::make('upload_report')
                        ->label('')
                        ->tooltip('Upload Report Document')
                        ->icon('heroicon-o-arrow-up-tray')
                        ->color('primary')
                        ->modalHeading(fn($record) => "Upload Report Document - {$record->test_name}")
                        ->modalWidth('2xl')
                        ->modalSubmitAction(function ($action, $record) {
                            $model = $record->type === 'test'
                                ? \App\Models\BookingTest::find($record->record_id)
                                : \App\Models\BookingTestItem::find($record->record_id);
                            $currentStatus = $model?->test_status ?? $record->test_status ?? 'Pending';
                            if (! in_array($currentStatus, ['Processing Start', 'Approved'])) {
                                return false;
                            }
                            return null;
                        })
                        ->form(function ($record) {
                            $model = $record->type === 'test'
                                ? \App\Models\BookingTest::find($record->record_id)
                                : \App\Models\BookingTestItem::find($record->record_id);

                            $currentStatus = $model?->test_status ?? $record->test_status ?? 'Pending';
                            $isEligible = in_array($currentStatus, ['Processing Start', 'Approved']);

                            if (! $isEligible) {
                                return [
                                    Forms\Components\Placeholder::make('not_eligible_warning')
                                        ->label('')
                                        ->content(new \Illuminate\Support\HtmlString("
                                            <div class='p-4 bg-rose-50 dark:bg-rose-950/40 rounded-xl border-2 border-rose-400 dark:border-rose-700 text-rose-900 dark:text-rose-200 text-sm space-y-3'>
                                                <div class='flex items-center gap-2 font-bold text-base text-rose-700 dark:text-rose-300'>
                                                    <svg class='w-6 h-6 inline text-rose-600 shrink-0' fill='none' stroke='currentColor' viewBox='0 0 24 24'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'></path></svg>
                                                    Upload Disabled: Complete 5 Test Status Steps First
                                                </div>
                                                <p>This test cannot accept report documents yet because it has not completed the 5-step test status progression:</p>
                                                <div class='p-3 bg-white dark:bg-gray-800 rounded-lg border border-rose-200 dark:border-rose-800 text-xs space-y-1'>
                                                    <div><strong>Test:</strong> {$record->test_name}</div>
                                                    <div><strong>UHID:</strong> {$record->uhid} | <strong>Booking ID:</strong> {$record->order_id}</div>
                                                    <div><strong>Current Status:</strong> <span class='font-bold text-rose-600 dark:text-rose-400'>{$currentStatus}</span></div>
                                                </div>
                                                <div class='text-xs bg-rose-100 dark:bg-rose-900/60 p-3 rounded-lg border border-rose-300 dark:border-rose-700 font-medium space-y-1'>
                                                    <div class='font-bold text-rose-800 dark:text-rose-200'>Required Progression:</div>
                                                    <div>1. Pending &rarr; 2. Acknowledged &rarr; 3. Lab Receiving &rarr; 4. Department Receiving &rarr; <strong>5. Processing Start</strong></div>
                                                    <div class='text-gray-600 dark:text-gray-300 text-[11px] pt-1'>Please use <strong>Update Test Status</strong> to complete these steps up to <em>Processing Start</em>. Document Upload will then automatically become enabled.</div>
                                                </div>
                                            </div>
                                        ")),
                                ];
                            }

                            $existingFiles = [];
                            if (!empty($model?->report_file)) {
                                $rawFile = $model->report_file;
                                $existingFiles[] = str_starts_with($rawFile, 'reports/') ? $rawFile : 'reports/' . $rawFile;
                            }

                            return [
                                Forms\Components\Placeholder::make('selected_summary')
                                    ->label('Selected Test Record (Ready for Upload)')
                                    ->content(new \Illuminate\Support\HtmlString("
                                        <div class='p-3.5 bg-primary-50 dark:bg-primary-950/40 rounded-xl border border-primary-200 dark:border-primary-800 text-sm space-y-2'>
                                            <div class='flex flex-wrap items-center justify-between gap-2'>
                                                <span class='font-bold text-primary-700 dark:text-primary-300 text-base'>
                                                    1 Test Record Ready
                                                </span>
                                                <span class='text-xs px-2.5 py-0.5 bg-primary-100 dark:bg-primary-900 text-primary-800 dark:text-primary-200 rounded-full font-semibold'>
                                                    Patient: {$record->patient_name}
                                                </span>
                                            </div>
                                            <div class='text-xs text-gray-600 dark:text-gray-300 flex flex-wrap gap-x-4 gap-y-1'>
                                                <span><strong>UHID:</strong> {$record->uhid}</span>
                                                <span><strong>Booking ID:</strong> {$record->order_id}</span>
                                                <span><strong>Status:</strong> {$currentStatus}</span>
                                            </div>
                                            <div class='pt-2 border-t border-primary-100 dark:border-primary-900/50'>
                                                <span class='text-xs font-semibold text-gray-700 dark:text-gray-300'>Target Test:</span>
                                                <ul class='list-disc list-inside mt-1 space-y-0.5 text-xs text-gray-600 dark:text-gray-300'>
                                                    <li>{$record->test_name} (UHID: {$record->uhid}, Booking: {$record->order_id}) [{$currentStatus}]</li>
                                                </ul>
                                            </div>
                                        </div>
                                    ")),

                                Forms\Components\FileUpload::make('report_files')
                                    ->label('Report Document(s) (PDF)')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->directory('reports')
                                    ->maxSize(10240)
                                    ->multiple()
                                    ->reorderable()
                                    ->openable()
                                    ->downloadable()
                                    ->required(empty($existingFiles))
                                    ->default($existingFiles)
                                    ->helperText('Upload a PDF report file (or multiple pages to merge). It will be attached to ' . htmlspecialchars($record->test_name) . '.'),

                                Forms\Components\Textarea::make('remark')
                                    ->label('Remark / Note')
                                    ->rows(2)
                                    ->placeholder('Add optional remark for this test report...')
                                    ->default($model?->remark),
                            ];
                        })
                        ->action(function ($record, array $data) {
                            $model = $record->type === 'test'
                                ? \App\Models\BookingTest::find($record->record_id)
                                : \App\Models\BookingTestItem::find($record->record_id);

                            $currentStatus = $model?->test_status ?? $record->test_status ?? 'Pending';
                            if (! in_array($currentStatus, ['Processing Start', 'Approved'])) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Upload blocked: Complete 5 test status steps first.')
                                    ->body('This test must reach Processing Start before uploading a document.')
                                    ->danger()
                                    ->send();
                                return;
                            }

                            $uploadedFiles = $data['report_files'] ?? [];
                            $remark = $data['remark'] ?? null;

                            if (empty($uploadedFiles) && empty($model?->report_file)) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Please select at least one PDF report document.')
                                    ->danger()
                                    ->send();
                                return;
                            }

                            $bookingId = $record->booking_id;
                            if (!$bookingId && $model) {
                                $bookingId = $model->booking_id ?? (\App\Models\BookingTest::find($model->booking_test_id)?->booking_id);
                            }
                            $labId = $record->lab_center_id ?? ($bookingId ? \DB::table('bookings')->where('id', $bookingId)->value('lab_center_id') : null);

                            $reportFileName = !empty($uploadedFiles)
                                ? self::processUploadedReportFiles($uploadedFiles, $labId ? (int)$labId : null)
                                : $model?->report_file;

                            $success = self::updateTestRecordReport(
                                $record->record_id,
                                $record->type,
                                $reportFileName,
                                $remark,
                                false
                            );

                            if ($success) {
                                \Filament\Notifications\Notification::make()
                                    ->title('Successfully uploaded document for 1 test record.')
                                    ->body("Document attached to {$record->test_name}. Ready for Report Approval.")
                                    ->success()
                                    ->send();
                            }
                        }),

                    Tables\Actions\Action::make('view')
                        ->label('')
                        ->tooltip('View Report Details & PDF')
                        ->icon('heroicon-o-eye')
                        ->modalHeading('Report Details & Review')
                        ->modalWidth('4xl')
                        ->modalContent(function ($record) {
                            $patientId = $record->patient_id ?? \DB::table('bookings')
                                ->where('id', $record->booking_id)
                                ->value('patient_id');

                            $documents = collect();
                            if ($patientId) {
                                $documents = \DB::table('patient_documents')
                                    ->where('patient_id', $patientId)
                                    ->get();
                            }

                            $labMapping = \DB::table('lab_test_mappings')
                                ->where('test_id', $record->test_id ?? $record->record_id)
                                ->first();

                            $labId = $record->lab_center_id ?? \DB::table('bookings')
                                ->where('id', $record->booking_id)
                                ->value('lab_center_id');

                            $labName = $record->lab_name ?? ($labId ? \DB::table('labs')->where('id', $labId)->value('name') : null); 

                            $testModel = $record->type === 'test'
                                ? \App\Models\BookingTest::find($record->record_id)
                                : \App\Models\BookingTestItem::find($record->record_id);

                            $statusLogs = collect();
                            if ($testModel) {
                                $statusLogs = \App\Models\TestStatusLog::where(function ($q) use ($record, $testModel) {
                                        if ($record->type === 'test') {
                                            $q->where('booking_test_id', $testModel->id);
                                        } else {
                                            $q->where('booking_test_item_id', $testModel->id);
                                        }
                                    })
                                    ->orderBy('created_at', 'asc')
                                    ->get()
                                    ->map(function ($log) {
                                        $userName = \App\Models\User::where('id', $log->updated_by)->value('name');
                                        return [
                                            'status' => $log->status,
                                            'updated_by' => $userName ?? 'System',
                                            'updated_at' => $log->created_at,
                                        ];
                                    });
                            }

                            $recollectionLogs = collect();
                            if ($testModel) {
                                $recollectionLogs = \App\Models\RecollectionLog::where(function ($q) use ($record, $testModel) {
                                        if ($record->type === 'test') {
                                            $q->where('booking_test_id', $testModel->id);
                                        } else {
                                            $q->where('booking_test_item_id', $testModel->id);
                                        }
                                    })
                                    ->orderBy('recollected_at', 'asc')
                                    ->get()
                                    ->map(function ($log) {
                                        return [
                                            'remark' => $log->remark,
                                            'recollected_at' => $log->recollected_at,
                                            'user_name' => \App\Models\User::where('id', $log->user_id)->value('name') ?? 'System',
                                        ];
                                    });
                            }

                            $approvalLogs = collect();
                            if ($record) {
                                $approvalLogs = \App\Models\ReportApprovalLog::where(function ($q) use ($record) {
                                        if ($record->type === 'test') {
                                            $q->where('booking_test_id', $record->record_id);
                                        } else {
                                            $q->where('booking_test_item_id', $record->record_id);
                                        }
                                    })
                                    ->orderBy('created_at', 'asc')
                                    ->get()
                                    ->map(function ($log) {
                                        return [
                                            'status' => $log->status,
                                            'remark' => $log->remark,
                                            'created_at' => $log->created_at,
                                            'approved_by' => \App\Models\User::find($log->approved_by)?->name ?? 'System',
                                        ];
                                    });
                            }

                            return view('filament.pages.view-report', [
                                'record' => $record,
                                'documents' => $documents,
                                'labMapping' => $labMapping,
                                'labName' => $labName,
                                'statusLogs' => $statusLogs,
                                'recollectionLogs' => $recollectionLogs, 
                                'approvalLogs' => $approvalLogs,
                            ]);
                        })
                        ->modalFooterActions([]),
                ])
                ->defaultSort('created_at', 'desc');
    }
            
    public static function processUploadedReportFiles(array|string $uploadedFiles, ?int $labId = null): ?string
    {
        $files = is_array($uploadedFiles) ? array_filter($uploadedFiles) : (blank($uploadedFiles) ? [] : [$uploadedFiles]);
        if (empty($files)) {
            return null;
        }

        $storage = \Illuminate\Support\Facades\Storage::disk('public');
        $resolvedLocalPaths = [];

        foreach ($files as $file) {
            $uploadedFilePath = $file;
            if (str_contains($uploadedFilePath, 'livewire-tmp')) {
                $tempPath = storage_path('app/' . $uploadedFilePath);
                $finalPath = 'reports/' . basename($uploadedFilePath);
                if (file_exists($tempPath)) {
                    $storage->put($finalPath, file_get_contents($tempPath));
                    $uploadedFilePath = $finalPath;
                }
            }

            if (!str_starts_with($uploadedFilePath, 'reports/')) {
                $uploadedFilePath = 'reports/' . ltrim($uploadedFilePath, '/');
            }

            $uploadedPath = storage_path('app/public/' . $uploadedFilePath);
            if (file_exists($uploadedPath)) {
                $decryptedPath = \App\Services\PdfHandlerService::preparePdf($uploadedPath);
                $resolvedLocalPaths[] = (file_exists($decryptedPath)) ? $decryptedPath : $uploadedPath;
            }
        }

        if (empty($resolvedLocalPaths)) {
            return null;
        }

        $reportDir = storage_path('app/public/reports');
        if (!is_dir($reportDir)) {
            mkdir($reportDir, 0755, true);
        }

        $headerData = null;
        if ($labId) {
            $headerData = \App\Models\ReportHeader::where('lab_id', $labId)
                ->where('active', true)
                ->first();
        }

        $headerImg = $headerData && $headerData->header_image
            ? storage_path('app/public/' . $headerData->header_image)
            : null;

        $footerImg = $headerData && $headerData->footer_image
            ? storage_path('app/public/' . $headerData->footer_image)
            : null;

        $headerHeight = $headerData->header_height ?? 25;
        $footerHeight = $headerData->footer_height ?? 25;

        // If single file uploaded
        if (count($resolvedLocalPaths) === 1) {
            $sourcePath = $resolvedLocalPaths[0];
            $baseFile = basename($sourcePath);

            $cleanBaseName = preg_replace('/_decrypted(\.pdf)$/i', '$1', $baseFile);
            if ($cleanBaseName !== $baseFile) {
                $targetPath = storage_path('app/public/reports/' . $cleanBaseName);
                if (!file_exists($targetPath)) {
                    copy($sourcePath, $targetPath);
                }
                $baseFile = $cleanBaseName;
            }

            $modifiedPath = storage_path('app/public/reports/modified_' . $baseFile);

            $pdf = new \setasign\Fpdi\TcpdfFpdi();
            $pdf->SetAutoPageBreak(false);
            $pdf->setPrintHeader(false);
            $pdf->setPrintFooter(false);

            try {
                $pageCount = $pdf->setSourceFile($sourcePath);
                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $tpl = $pdf->importPage($pageNo);
                    $size = $pdf->getTemplateSize($tpl);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tpl, 0, 0, $size['width'], $size['height']);

                    if ($headerImg && file_exists($headerImg)) {
                        $pdf->Image($headerImg, 0, 0, $size['width'], $headerHeight);
                    }

                    if ($footerImg && file_exists($footerImg)) {
                        $pdf->Image($footerImg, 0, $size['height'] - $footerHeight, $size['width'], $footerHeight);
                    }
                }
                $pdf->Output($modifiedPath, 'F');
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('PDF header stamping failed: ' . $e->getMessage());
            }

            return $baseFile;
        }

        // Multiple files uploaded: merge raw PDF and create modified stamped PDF
        $mergedBaseName = 'merged_report_' . date('YmdHis') . '_' . \Illuminate\Support\Str::random(6) . '.pdf';
        $mergedRawPath = storage_path('app/public/reports/' . $mergedBaseName);
        $mergedModifiedPath = storage_path('app/public/reports/modified_' . $mergedBaseName);

        $rawPdf = new \setasign\Fpdi\TcpdfFpdi();
        $rawPdf->SetAutoPageBreak(false);
        $rawPdf->setPrintHeader(false);
        $rawPdf->setPrintFooter(false);

        $stampedPdf = new \setasign\Fpdi\TcpdfFpdi();
        $stampedPdf->SetAutoPageBreak(false);
        $stampedPdf->setPrintHeader(false);
        $stampedPdf->setPrintFooter(false);

        $hasPages = false;

        foreach ($resolvedLocalPaths as $filePath) {
            try {
                $rawPageCount = $rawPdf->setSourceFile($filePath);
                for ($p = 1; $p <= $rawPageCount; $p++) {
                    $rawTpl = $rawPdf->importPage($p);
                    $rawSize = $rawPdf->getTemplateSize($rawTpl);
                    $rawPdf->AddPage($rawSize['orientation'], [$rawSize['width'], $rawSize['height']]);
                    $rawPdf->useTemplate($rawTpl, 0, 0, $rawSize['width'], $rawSize['height']);
                    $hasPages = true;
                }

                $stampedPageCount = $stampedPdf->setSourceFile($filePath);
                for ($p = 1; $p <= $stampedPageCount; $p++) {
                    $stampedTpl = $stampedPdf->importPage($p);
                    $stampedSize = $stampedPdf->getTemplateSize($stampedTpl);
                    $stampedPdf->AddPage($stampedSize['orientation'], [$stampedSize['width'], $stampedSize['height']]);
                    $stampedPdf->useTemplate($stampedTpl, 0, 0, $stampedSize['width'], $stampedSize['height']);

                    if ($headerImg && file_exists($headerImg)) {
                        $stampedPdf->Image($headerImg, 0, 0, $stampedSize['width'], $headerHeight);
                    }

                    if ($footerImg && file_exists($footerImg)) {
                        $stampedPdf->Image($footerImg, 0, $stampedSize['height'] - $footerHeight, $stampedSize['width'], $footerHeight);
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Error merging PDF file ' . $filePath . ': ' . $e->getMessage());
            }
        }

        if ($hasPages) {
            $rawPdf->Output($mergedRawPath, 'F');
            $stampedPdf->Output($mergedModifiedPath, 'F');
            return $mergedBaseName;
        }

        return null;
    }

    public static function updateTestRecordReport(
        $recordOrId,
        string $type,
        ?string $reportFileName,
        ?string $remark,
        bool $autoApprove,
        ?int $userId = null
    ): bool {
        $userId = $userId ?? auth()->id();
        $recordId = is_object($recordOrId) ? $recordOrId->record_id : $recordOrId;
        $type = is_object($recordOrId) ? ($recordOrId->type ?? $type) : $type;

        $model = ($type === 'test')
            ? \App\Models\BookingTest::find($recordId)
            : \App\Models\BookingTestItem::find($recordId);

        if (!$model) {
            return false;
        }

        $bookingId = $model->booking_id ?? (\App\Models\BookingTest::find($model->booking_test_id)?->booking_id);

        $updateData = [];
        if ($remark !== null) {
            $updateData['remark'] = $remark;
        }

        if (!empty($reportFileName)) {
            $updateData['report_file'] = $reportFileName;
            $updateData['report_uploaded_by'] = $userId;
            $updateData['report_uploaded_at'] = now();
        }

        if ($autoApprove) {
            $updateData['report_status'] = 'Approved';
            $updateData['report_approved_by'] = $userId;
            $updateData['report_approved_at'] = now();
            $updateData['test_status'] = 'Approved';
            $updateData['sample_status'] = 'Collected';
        }

        $model->update($updateData);

        if ($autoApprove) {
            \App\Models\ReportApprovalLog::create([
                'booking_id' => $bookingId,
                'booking_test_id' => ($model instanceof \App\Models\BookingTest) ? $model->id : null,
                'booking_test_item_id' => ($model instanceof \App\Models\BookingTestItem) ? $model->id : null,
                'status' => 'Approved',
                'remark' => $remark ?? 'Approved on document upload',
                'approved_by' => $userId,
            ]);

            \App\Models\TestStatusLog::create([
                'booking_id' => $bookingId,
                'booking_test_id' => ($model instanceof \App\Models\BookingTest) ? $model->id : null,
                'booking_test_item_id' => ($model instanceof \App\Models\BookingTestItem) ? $model->id : null,
                'status' => 'Approved',
                'updated_by' => $userId,
            ]);
        }

        return true;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
        ];
    }
}