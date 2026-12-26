<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportCheckResource\Pages;
use App\Models\BookingTest;
use App\Models\BookingTestItem;
use App\Models\Department;
use App\Models\RecollectionLog;
use App\Models\Report;
use App\Models\ReportApprovalLog;
use App\Models\TestStatusLog;
use App\Models\User;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ReportCheckResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationGroup = 'Booking Management';

    protected static ?string $navigationLabel = 'Print Report';

    protected static ?string $slug = 'report-check';

    protected static ?string $modelLabel = 'Print Report';

    public static function getEloquentQuery(): Builder
    {
        return Report::query()
            ->where('sample_status', 'Collected')
            ->where(function ($q) {
                $q->where('report_status', 'Approved')
                  ->orWhere('test_status', 'Approved');
            })
            ->whereNotNull('report_file')
            ->where('report_file', '!=', '');
    }

    private static function markFirstPrinted($record)
    {
        $userId = auth()->id();
        $now = now();

        $item = null;
        $test = null;

        // Try fetching from both possible tables
        if (! empty($record->booking_test_item_id)) {
            $item = BookingTestItem::find($record->booking_test_item_id);
        } elseif (! empty($record->booking_test_id)) {
            $test = BookingTest::find($record->booking_test_id);
        } elseif (! empty($record->record_id)) {
            // Fallback — try record_id as booking_test_id
            $test = BookingTest::find($record->record_id);
        }

        if ($item && ! $item->first_printed_by) {
            $item->update([
                'first_printed_by' => $userId,
                'first_printed_at' => $now,
            ]);
        }

        if ($test && ! $test->first_printed_by) {
            $test->update([
                'first_printed_by' => $userId,
                'first_printed_at' => $now,
            ]);
        }
    }

    private static function resolveReportFilePath($record, string $version): ?string
    {
        if (! $record || empty($record->report_file)) {
            return null;
        }

        $forceWithoutHeaderFooter = (bool) ($record->remove_header_footer ?? false);
        $requestedVersion = $forceWithoutHeaderFooter ? 'without' : $version;

        $raw = trim($record->report_file);
        $file = basename($raw);
        $originalFile = preg_replace('/^modified_/', '', $file);

        $candidates = [];
        $rawPath = $raw;

        if (str_contains($rawPath, DIRECTORY_SEPARATOR) || str_contains($rawPath, '/')) {
            $candidates[] = $rawPath;
            $candidates[] = str_replace('public/', '', $rawPath);
            $candidates[] = public_path($rawPath);
            $candidates[] = storage_path($rawPath);
            $candidates[] = storage_path('app/public/'.ltrim($rawPath, '/'));
        }

        if ($requestedVersion === 'with') {
            $candidates[] = storage_path('app/public/reports/modified_'.$originalFile);
            $candidates[] = storage_path('app/public/reports/'.$originalFile);
            $candidates[] = storage_path('app/public/modified_'.$originalFile);
            $candidates[] = storage_path('app/public/'.$originalFile);
            $candidates[] = public_path('storage/reports/modified_'.$originalFile);
            $candidates[] = public_path('storage/reports/'.$originalFile);
            $candidates[] = public_path('storage/'.$originalFile);
        } else {
            $candidates[] = storage_path('app/public/reports/'.$originalFile);
            $candidates[] = storage_path('app/public/'.$originalFile);
            $candidates[] = public_path('storage/reports/'.$originalFile);
            $candidates[] = public_path('storage/'.$originalFile);
        }

        $candidates[] = storage_path('app/public/reports/'.$file);
        $candidates[] = storage_path('app/public/'.$file);
        $candidates[] = public_path('storage/reports/'.$file);
        $candidates[] = public_path('storage/'.$file);

        $candidates = array_values(array_unique(array_filter($candidates)));

        foreach ($candidates as $path) {
            if (is_string($path) && file_exists($path) && is_file($path)) {
                return $path;
            }
        }

        \Log::error('Report PDF System Disconnect - Not Found', [
            'report_file' => $record->report_file,
            'version' => $version,
            'requestedVersion' => $requestedVersion,
            'originalFile' => $originalFile,
            'checked_candidates' => $candidates,
            'checked_count' => count($candidates),
        ]);

        return null;
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->contentFooter(view('filament.custom.report-table-style'))
            ->checkIfRecordIsSelectableUsing(function ($record) {
                return !empty($record->report_file) && ($record->report_status === 'Approved' || $record->test_status === 'Approved') && $record->sample_status === 'Collected';
            })
            ->columns([
                TextColumn::make('serial')
                    ->label('S.No.')
                    ->getStateUsing(fn ($record, $rowLoop, $livewire) => ((int) $livewire->getTableRecordsPerPage() * ((int) $livewire->getTablePage() - 1)) + $rowLoop->iteration
                    )

                    ->sortable(false)
                    ->alignCenter(),
                TextColumn::make('uhid')->label('UHID')->searchable(),
                TextColumn::make('order_id')->label('Booking ID')->searchable(),
                TextColumn::make('patient_name')->label('Patient')
                    ->formatStateUsing(function ($state) {
                        // Split the name by space
                        $parts = explode(' ', trim($state));
                        $first = $parts[0] ?? '';
                        $last = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '';

                        // Return HTML with line break
                        return "<span>{$first}<br>{$last}</span>";
                    })
                    ->html()
                    ->searchable(),
                TextColumn::make('patient_info')
                    ->label('Age / Sex')
                    ->getStateUsing(function ($record) {
                        return $record->age.' / '.ucfirst($record->gender);
                    }),

                TextColumn::make('mobile')->label('Mobile')->searchable()->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('lab_name')
                    ->label('Lab')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('test_name')->label('Test Name')->searchable(),
                TextColumn::make('department_name')->label('Department')->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('sub_department_name')->label('Sub Dep')->toggleable(isToggledHiddenByDefault: false),
                // TextColumn::make('type')->label('Type')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('sample_type')->label('Sample Type')->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('barcode')->label('Barcode'),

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
                    ->formatStateUsing(fn ($state) => $state)
                    ->extraAttributes(fn ($record) => [
                        'class' => 'status-cell status-'.Str::slug($record->test_status ?? 'unknown'),
                    ]),

                BadgeColumn::make('sample_status')
                    ->label('Sample Status')
                    ->colors([
                        'gray' => 'Not Collected',
                        'info' => 'Collected',
                        'warning' => 'Re-Collection',
                    ])
                    ->formatStateUsing(fn ($state) => $state),

                TextColumn::make('created_at')
                    ->label('Booking Date')
                    ->dateTime('d-M-Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

                TextColumn::make('report_approved_at')
                    ->label('Approved At')
                    ->dateTime('d-M-Y, h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->bulkActions([
    Tables\Actions\BulkAction::make('bulk_print')
        ->label('Print Selected Reports')
        ->icon('heroicon-o-printer')
        ->color('success')
        ->requiresConfirmation()
        ->form([
             Forms\Components\Radio::make('version')
                 ->label('Choose Version to Print')
                 ->options([
                     'with' => 'With Header/Footer',
                     'without' => 'Without Header/Footer',
                 ])
                 ->default('with'),
        ])
        ->action(function ($records, $data, $livewire) {
            $reportDir = storage_path('app/public/reports');
            if (! is_dir($reportDir)) {
                mkdir($reportDir, 0755, true);
            }

            $mergedFilePath = $reportDir.'/merged_print_'.time().'.pdf';
            $pdf = new \setasign\Fpdi\TcpdfFpdi;

            foreach ($records as $record) {
                if (! in_array($record->report_status, ['Approved', 'Hold']) && ($record->test_status ?? '') !== 'Approved') {
                    continue; // Skip non-approved reports
                }

                // Ensure version is available
                $version = $data['version'] ?? 'with';

                /** ✅ Only update first_printed_by/at when button clicked */
                $userId = auth()->id();
                $now = now();

                $test = null;
                $item = null;

                $type = strtolower($record->type ?? '');

                if (! empty($record->booking_test_item_id)) {
                    $item = BookingTestItem::find($record->booking_test_item_id);
                } elseif (! empty($record->booking_test_id)) {
                    $test = BookingTest::find($record->booking_test_id);

                    // 🧩 For package types, also fetch all items under this booking_test_id
                    if ($type === 'package' && $test) {
                        $items = BookingTestItem::where('booking_test_id', $test->id)->get();
                    }
                } elseif (! empty($record->record_id)) {
                    $test = BookingTest::find($record->record_id);
                }

                // ✅ Only process if the report itself is Approved
                if ($record->report_status === 'Approved' || ($record->test_status ?? '') === 'Approved') {

                    // For single test
                    if ($type === 'test' && $test && ! $test->first_printed_by) {
                        $test->update([
                             'first_printed_by' => $userId,
                             'first_printed_at' => $now,
                        ]);
                    }

                    // For package (update only Approved test items)
                    if ($type === 'package' && ! empty($items)) {
                        foreach ($items as $itm) {
                            if (
                                $itm->report_status === 'Approved' &&   // ✅ only approved ones
                                ! $itm->first_printed_by
                            ) {
                                $itm->update([
                                    'first_printed_by' => $userId,
                                    'first_printed_at' => $now,
                                ]);
                            }
                        }
                    }
                }
                // Resolve source PDF path (with/without header/footer)
                if (empty($record->report_file)) {
                    continue;
                }

                $sourcePath = self::resolveReportFilePath($record, $version);

                if (! $sourcePath) {
                    \Log::warning('Report print skipped because the PDF file was not found', [
                        'record_id' => $record->record_id,
                        'booking_id' => $record->booking_id,
                        'report_file' => $record->report_file,
                        'version' => $version,
                    ]);

                    continue;
                }

                // Handle HOLD watermark
                $finalPath = $sourcePath;
                if ($record->report_status === 'Hold') {
                    $fileName = basename($record->report_file);
                    $tempFile = storage_path('app/public/reports/temp_hold_'.$fileName);

                    $holdPdf = new \setasign\Fpdi\TcpdfFpdi;
                    try {
                        $pageCount = $holdPdf->setSourceFile($sourcePath);
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Skipped encrypted PDF: '.basename($sourcePath))
                            ->warning()
                            ->send();

                        continue;
                    }

                    for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                        $tpl = $holdPdf->importPage($pageNo);
                        $size = $holdPdf->getTemplateSize($tpl);
                        $holdPdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                        $holdPdf->useTemplate($tpl, 0, 0, $size['width'], $size['height']);
                        $holdPdf->SetFont('helvetica', 'B', 50);
                        $holdPdf->SetTextColor(255, 0, 0);
                        $holdPdf->StartTransform();
                        $holdPdf->Rotate(45, $size['width'] / 2, $size['height'] / 2);
                        $holdPdf->Text($size['width'] / 4, $size['height'] / 2, 'ON HOLD');
                        $holdPdf->StopTransform();
                    }

                    $holdPdf->Output($tempFile, 'F');
                    $finalPath = $tempFile;
                }

                // ✅ Merge into one file
                try {
                    $pageCount = $pdf->setSourceFile($finalPath);
                } catch (\Exception $e) {
                    Notification::make()
                        ->title('Skipped encrypted PDF: '.basename($finalPath))
                        ->warning()
                        ->send();

                    continue;
                }
                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $tpl = $pdf->importPage($pageNo);
                    $size = $pdf->getTemplateSize($tpl);
                    $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                    $pdf->useTemplate($tpl, 0, 0, $size['width'], $size['height']);
                }
            }

            if ($pdf->getNumPages() === 0) {
                Notification::make()
                    ->title('No valid reports found to print.')
                    ->danger()
                    ->send();

                return;
            }

            $pdf->Output($mergedFilePath, 'F');

            // ✅ Open merged PDF in new tab
            $url = asset('storage/reports/'.basename($mergedFilePath));
            $livewire->dispatch('open-new-tab', url: $url);

            Notification::make()
                ->title('Reports merged and ready for printing.')
                ->success()
                ->send();
        }),
])
            ->recordClasses(function ($record) {

                if (($record->test_status ?? null) === 'Hold') {
                    return 'bg-[#ffff00] text-black';
                }

                if (! empty($record->first_printed_by)) {
                    return 'bg-[#A569BD] text-white';
                }

                // 🧩 Otherwise, color rows by test_status
                return match ($record->test_status) {
                    'Department Receiving' => 'bg-[#9FE2BF] text-white',
                    'Acknowledged' => 'bg-[rgb(150_188_255_/_68%)] text-white',
                    'Lab Receiving' => 'bg-[rgb(100_237_200)] text-white',
                    'Processing Start' => 'bg-[rgb(115_243_124_/_73%)] text-white',
                    'Approved' => 'bg-[#00cc66] text-white',
                    'Hold' => 'bg-[#ffff00] text-white',
                    default => 'bg-[#D1D0CE] text-white',

                };

            })

            ->filters([
                // 📅 Date Range Filter
                Filter::make('created_at')
                    ->label('Date Range')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('From Date'),
                        Forms\Components\DatePicker::make('to')->label('To Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn ($q) => $q->whereDate('created_at', '>=', $data['from']))
                            ->when($data['to'], fn ($q) => $q->whereDate('created_at', '<=', $data['to']));
                    }),

                // 🧪 Test Status
                SelectFilter::make('test_status')
                    ->options([
                        'Approved' => 'Approved',
                    ])
                    ->label('Test Status'),

                SelectFilter::make('report_status')
                    ->options([
                        'Approved' => 'Report Approved',
                    ])
                    ->label('Report Status'),

                // 🧫 Sample Status
                SelectFilter::make('sample_status')
                    ->options([
                        'Collected' => 'Collected',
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
                    ->options(fn () => Department::whereNotNull('name')->pluck('name', 'name')->toArray()),

            ])
            ->actions([
                Tables\Actions\Action::make('print_single')
                    ->label('')
                    ->tooltip('Print Report PDF')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->form([
                        Forms\Components\Radio::make('version')
                            ->label('Choose Version to Print')
                            ->options([
                                'with' => 'With Header/Footer',
                                'without' => 'Without Header/Footer',
                            ])
                            ->default('with'),
                    ])
                    ->action(function ($record, array $data, $livewire) {
                        if (empty($record->report_file)) {
                            Notification::make()
                                ->title('No report file uploaded for this test.')
                                ->danger()
                                ->send();
                            return;
                        }

                        $version = $data['version'] ?? 'with';
                        self::markFirstPrinted($record);

                        $sourcePath = self::resolveReportFilePath($record, $version);
                        if (!$sourcePath || !file_exists($sourcePath)) {
                            Notification::make()
                                ->title('Report PDF file not found.')
                                ->danger()
                                ->send();
                            return;
                        }

                        $finalPath = $sourcePath;
                        if ($record->report_status === 'Hold') {
                            $fileName = basename($record->report_file);
                            $tempFile = storage_path('app/public/reports/temp_hold_' . $fileName);
                            $holdPdf = new \setasign\Fpdi\TcpdfFpdi();
                            try {
                                $pageCount = $holdPdf->setSourceFile($sourcePath);
                                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                                    $tpl = $holdPdf->importPage($pageNo);
                                    $size = $holdPdf->getTemplateSize($tpl);
                                    $holdPdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                                    $holdPdf->useTemplate($tpl, 0, 0, $size['width'], $size['height']);
                                    $holdPdf->SetFont('helvetica', 'B', 50);
                                    $holdPdf->SetTextColor(255, 0, 0);
                                    $holdPdf->StartTransform();
                                    $holdPdf->Rotate(45, $size['width'] / 2, $size['height'] / 2);
                                    $holdPdf->Text($size['width'] / 4, $size['height'] / 2, 'ON HOLD');
                                    $holdPdf->StopTransform();
                                }
                                $holdPdf->Output($tempFile, 'F');
                                $finalPath = $tempFile;
                            } catch (\Exception $e) {
                                // fallback
                            }
                        }

                        $fileName = basename($finalPath);
                        $publicReportPath = storage_path('app/public/reports/' . $fileName);
                        if (!file_exists($publicReportPath)) {
                            copy($finalPath, $publicReportPath);
                        }

                        $url = asset('storage/reports/' . $fileName);
                        $livewire->dispatch('open-new-tab', url: $url);

                        Notification::make()
                            ->title('Report ready for printing.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('view')
                    ->label('')
                    ->tooltip('View Report Details & PDF')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Report Details & Review')
                    ->modalWidth('4xl')
                    ->modalContent(function ($record) {
                        // Get patient ID from booking
                        $patientId = $record->patient_id ?? \DB::table('bookings')
                            ->where('id', $record->booking_id)
                            ->value('patient_id');

                        //  Get patient documents
                        $documents = collect();
                        if ($patientId) {
                            $documents = \DB::table('patient_documents')
                                ->where('patient_id', $patientId)
                                ->get();
                        }
                        //  Get lab test mapping info
                        $labMapping = \DB::table('lab_test_mappings')
                            ->where('test_id', $record->test_id ?? $record->record_id)
                            ->first();

                        $labId = $record->lab_center_id ?? \DB::table('bookings')
                            ->where('id', $record->booking_id)
                            ->value('lab_center_id');

                        // 🔹 Fetch lab name from labs table
                        $labName = $record->lab_name ?? ($labId ? \DB::table('labs')->where('id', $labId)->value('name') : null);

                        // 🔹 Detect if record is from BookingTest or BookingTestItem
                        $testModel = $record->type === 'test'
                            ? BookingTest::find($record->record_id)
                            : BookingTestItem::find($record->record_id);

                        // 🔹 Fetch all status logs
                        $statusLogs = collect();

                        if ($testModel) {
                            $statusLogs = TestStatusLog::where(function ($q) use ($record, $testModel) {
                                if ($record->type === 'test') {
                                    $q->where('booking_test_id', $testModel->id);
                                } else {
                                    $q->where('booking_test_item_id', $testModel->id);
                                }
                            })
                                ->orderBy('created_at', 'asc')
                                ->get()
                                ->map(function ($log) {
                                    $userName = User::where('id', $log->updated_by)->value('name');

                                    return [
                                        'status' => $log->status,
                                        'updated_by' => $userName ?? 'System',
                                        'updated_at' => $log->created_at,
                                    ];
                                });
                        }

                        // 🔹 Fetch all re-collection logs
                        $recollectionLogs = collect();

                        if ($testModel) {
                            $recollectionLogs = RecollectionLog::where(function ($q) use ($record, $testModel) {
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
                                        'user_name' => User::where('id', $log->user_id)->value('name') ?? 'System',
                                    ];
                                });
                        }

                        // ✅ Fetch all report approval logs for this test
                        $approvalLogs = collect();

                        if ($record) {
                            $approvalLogs = ReportApprovalLog::where(function ($q) use ($record) {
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
                                        'approved_by' => User::find($log->approved_by)?->name ?? 'System',
                                    ];
                                });
                        }

                        $test = null;

                        if ($record->booking_test_item_id) {
                            $test = BookingTestItem::find($record->booking_test_item_id);
                        } elseif ($record->booking_test_id) {
                            $test = BookingTest::find($record->booking_test_id);
                        }

                        return view('filament.pages.view-print-report', [
                            'record' => $record,
                            'documents' => $documents,
                            'labMapping' => $labMapping,
                            'labName' => $labName,
                            'statusLogs' => $statusLogs,
                            'recollectionLogs' => $recollectionLogs,
                            'approvalLogs' => $approvalLogs,
                            'printedBy' => $test?->first_printed_by,
                            'printedAt' => $test?->first_printed_at,
                        ]);
                    })
                    ->modalFooterActions([]),
            ])
            ->defaultSort('report_approved_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReportChecks::route('/'),
        ];
    }
}
