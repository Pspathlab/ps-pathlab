<?php

namespace App\Filament\Resources\TestResource\Pages;

use App\Filament\Resources\TestResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use App\Models\Test;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;
use Filament\Forms\Components\FileUpload;

class CreateTest extends CreateRecord
{
    protected static string $resource = TestResource::class;

	// protected function getHeaderActions(): array
	//     {
	//         return [
	//             Actions\Action::make('Upload CSV')
	//                 ->icon('heroicon-o-arrow-up-tray')
	//                 ->form([
	//                     FileUpload::make('csv_file')
	//                         ->label('Upload CSV File')
	//                         ->disk('local')
	//                         ->directory('/')
	//                         ->preserveFilenames()
	//                         ->acceptedFileTypes(['text/csv', 'text/plain', 'application/csv'])
	//                         ->required(),
	//                 ])
	//                 ->action(function (array $data) {
	//     $path = Storage::disk('local')->path($data['csv_file']);

	//     if (!file_exists($path)) {
	//         Notification::make()
	//             ->title('File Missing')
	//             ->danger()
	//             ->body('Uploaded CSV file could not be found.')
	//             ->send();
	//         return;
	//     }

	//     $file = fopen($path, 'r');
	//     $header = fgetcsv($file);

	//     // Trim header keys to avoid whitespace issues
	//     $header = array_map('trim', $header);

	//     $importedCount = 0;

	//     while (($row = fgetcsv($file)) !== false) {
	//         if (count($row) !== count($header)) {
	//             continue; // Skip if row count mismatch
	//         }

	//         $testData = array_combine($header, array_map('trim', $row));

	//         if (!empty($testData['name'])) {
	//             Test::create([
	//                 'name' => $testData['name'],
	//                 'category' => $testData['category'] ?? null,
	//                 'description' => $testData['description'] ?? null,
	//                 'specimen_requirement' => $testData['specimen_requirement'] ?? null,
	//                 'created_by' => auth()->id(),
	//             ]);
	//             $importedCount++;
	//         }
	//     }

	//     fclose($file);
	//     Storage::disk('local')->delete($data['csv_file']);

	//     if ($importedCount > 0) {
	//         Notification::make()
	//             ->title('CSV Imported')
	//             ->success()
	//             ->body("Successfully imported {$importedCount} test(s).")
	//             ->send();
	//     } else {
	//         Notification::make()
	//             ->title('No Data Imported')
	//             ->danger()
	//             ->body('CSV file was read but no valid test rows were found.')
	//             ->send();
	//     }
	// })

	//                 ->modalHeading('Import Tests from CSV')
	//                 ->modalSubmitActionLabel('Upload & Import'),
	//         ];
	//     }


}
