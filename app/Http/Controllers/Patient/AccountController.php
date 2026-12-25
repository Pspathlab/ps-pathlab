<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Appointment;
use App\Models\Patient;
use App\Services\UhidService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use setasign\Fpdi\TcpdfFpdi;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now();
        // Logged-in patient
        $loggedPatient = Auth::guard('patient')->user();

        // Selected patient (default = logged-in patient)
        $selectedPatientId = $request->get('patient_id', $loggedPatient->id);

        // Selected family member (secure)
        $patient = Patient::where('id', $selectedPatientId)
            ->where('mobile', $loggedPatient->mobile)
            ->firstOrFail();

        // FAMILY MEMBERS
        $familyPatients = Patient::where('mobile', $loggedPatient->mobile)
            ->orderBy('created_at', 'asc')
            ->get();

        $familyPatientIds = $familyPatients->pluck('id');
        // PRIMARY ADDRESS (patient table)
        $primaryAddress = [
            'tag' => 'Primary',
            'full_address' => $patient->full_address,
            'city' => $patient->city,
            'state' => $patient->state,
            'country' => $patient->country,
            'pin_code' => $patient->pin_code,
            'is_primary' => true,
        ];

        // ✅ OTHER ADDRESSES (patient-wise)
        $addresses = Address::where('patient_id', $patient->id)
            ->orderByDesc('is_default')
            ->get();

        $appointments = Appointment::with([
            'items.directTest',
            'items.labTestMapping.test',
            'items.package',
            'patient',
            'lab',
        ])
            ->whereIn('patient_id', $familyPatientIds)
            ->orderByDesc('created_at')
            ->get();

        $now = Carbon::now();

        $appointments = $appointments->map(function ($booking) use ($now) {

            $dates = $booking->items
                ->pluck('preferred_date')
                ->map(fn ($d) => Carbon::parse($d));

            // Upcoming → nearest future date
            $nextDate = $dates->filter(fn ($d) => $d->gte($now))->sort()->first();

            // Past → latest past date
            $lastDate = $dates->filter(fn ($d) => $d->lt($now))->sortDesc()->first();

            $booking->upcoming_date = $nextDate;
            $booking->past_date = $lastDate;

            return $booking;
        });

        $upcomingBookings = $appointments
            ->filter(fn ($b) => $b->upcoming_date)
            ->sortBy(fn ($b) => $b->upcoming_date) // ASC
            ->values();

        $pastBookings = $appointments
            ->filter(fn ($b) => ! $b->upcoming_date && $b->past_date)
            ->sortByDesc(fn ($b) => $b->past_date)
            ->values();

        $documents = $patient->documents()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient.account.index', compact('patient', 'familyPatients', 'primaryAddress',
            'addresses', 'appointments', 'upcomingBookings', 'pastBookings', 'documents'));
    }

    public function updateMember(Request $request, $id)
    {
        $current = Auth::guard('patient')->user();

        $member = Patient::where('id', $id)
            ->where('mobile', $current->mobile)
            ->firstOrFail();

        $request->merge([
            'middle_name' => $request->middle_name ?: null,
            'alternate_mobile' => $request->alternate_mobile ?: null,
            'email' => $request->email ?: null,
        ]);

        $validated = $request->validate([
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'dob' => 'required|date',
            'gender' => 'required',
            'alternate_mobile' => 'nullable|digits:10',
            'email' => 'nullable|email',
        ]);

        $member->update($validated);

        return redirect()
            ->route('patient.account')
            ->with('success', 'Family member profile updated successfully.');
    }

    public function storeAjax(Request $request)
    {
        try {
            $loggedPatient = auth('patient')->user();

            if (! $loggedPatient) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            // Validate input
            $validated = $request->validate([
                'title' => 'required|string|max:10',
                'first_name' => 'required|string|max:100',
                'middle_name' => 'nullable|string|max:100',
                'last_name' => 'required|string|max:100',
                'dob' => 'required|date',
                'gender' => 'required|string',
                'alternate_mobile' => 'nullable|digits:10',
                'email' => 'nullable|email',
                'country' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'city' => 'nullable|string|max:100',
                'pin_code' => 'nullable|string|max:10',
                'full_address' => 'nullable|string|max:500',
            ]);

            // Merge required defaults
            $data = array_merge($validated, [
                'uhid' => UhidService::generate(),
                'age' => Carbon::parse($request->dob)->age,
                'mobile' => $loggedPatient->mobile,
                'created_by' => 'Self',
            ]);

            $patient = Patient::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Family member added successfully',
                'html' => view('patient.partials.patient-card', compact('patient'))->render(),
            ]);

        } catch (\Throwable $e) {
            \Log::error('Add family member error:', ['error' => $e->getMessage(), 'request' => $request->all()]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function myReports(Request $request)
    {
        return $this->index($request);
    }

    public function checkReports(Request $request)
    {
        try {
            $request->validate([
                'patient_id' => 'required',
            ]);

            $loggedPatient = auth('patient')->user();

            $query = \DB::table('report_view')
                ->where('mobile', $loggedPatient->mobile)
                ->whereNotNull('report_file')
                ->where('report_status', 'Approved');

            $isAll = false;
            $patient = null;

            if ($request->patient_id !== 'all') {
                $patient = Patient::where('id', $request->patient_id)
                    ->where('mobile', $loggedPatient->mobile)
                    ->firstOrFail();

                $query->where('uhid', $patient->uhid);
            } else {
                $isAll = true;
            }

            if ($request->filled('date_filter')) {
                $filter = $request->date_filter;
                if ($filter == 'previous_date') {
                    $query->whereDate('created_at', Carbon::yesterday());
                } elseif ($filter == 'last_week') {
                    $query->whereDate('created_at', '>=', Carbon::now()->subWeek());
                } elseif ($filter == 'last_month') {
                    $query->whereDate('created_at', '>=', Carbon::now()->subMonth());
                } elseif ($filter == 'custom') {
                    if ($request->filled('from_date')) {
                        $query->whereDate('created_at', '>=', $request->from_date);
                    }
                    if ($request->filled('to_date')) {
                        $query->whereDate('created_at', '<=', $request->to_date);
                    }
                }
            }

            $reports = $query->orderByDesc('created_at')->get();

            foreach ($reports as $report) {
                $raw = trim($report->report_file ?? '');
                if (empty($raw)) {
                    $report->final_report_url = '#';
                    continue;
                }
                
                $file = basename($raw);
                $originalFile = preg_replace('/^modified_/', '', $file);

                $modifiedPath = storage_path('app/public/reports/modified_'.$originalFile);
                if (file_exists($modifiedPath)) {
                    $report->final_report_url = asset('storage/reports/modified_'.$originalFile);
                } else {
                    $report->final_report_url = asset('storage/reports/'.$originalFile);
                }
            }

            if ($reports->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No approved reports found.',
                ]);
            }

            return response()->json([
                'success' => true,
                'html' => view(
                    'patient.account.result',
                    compact('reports', 'patient', 'isAll')
                )->render(),
            ]);
        } catch (\Exception $e) {
            \Log::error('checkReports error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while loading reports: ' . $e->getMessage(),
            ]);
        }
    }

    public function checkBookingStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
        ]);

        $loggedPatient = auth('patient')->user();

        $tests = \DB::table('report_view')
            ->where('order_id', $request->order_id)
            ->where('mobile', $loggedPatient->mobile)
            ->select(
                'test_name',
                'department_name',
                'test_status',
                'sample_status',
                'created_at'
            )
            ->orderBy('test_name')
            ->get();

        if ($tests->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Order ID',
            ]);
        }

        return response()->json([
            'success' => true,
            'html' => view(
                'patient.account.booking-status-list',
                compact('tests')
            )->render(),
        ]);
    }

    // at profile side show report
    public function printMergedReport($order_id)
    {
        $loggedPatient = auth('patient')->user();

        $reports = \DB::table('report_view')
            ->where('order_id', $order_id)
            ->where('mobile', $loggedPatient->mobile)
            ->whereNotNull('report_file')
            ->where('report_status', 'Approved')
            ->orderByDesc('created_at')
            ->get();

        if ($reports->isEmpty()) {
            abort(404, 'No approved reports found for this order.');
        }

        $pdf = new TcpdfFpdi;

        foreach ($reports as $report) {
            $raw = trim($report->report_file);
            $file = basename($raw);
            $originalFile = preg_replace('/^modified_/', '', $file);

            $modifiedPath = storage_path('app/public/reports/modified_'.$originalFile);
            $rawPath = storage_path('app/public/reports/'.$originalFile);

            $sourcePath = file_exists($modifiedPath) ? $modifiedPath : (file_exists($rawPath) ? $rawPath : null);

            if ($sourcePath) {
                try {
                    $pageCount = $pdf->setSourceFile($sourcePath);
                    for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                        $tpl = $pdf->importPage($pageNo);
                        $size = $pdf->getTemplateSize($tpl);
                        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                        $pdf->useTemplate($tpl, 0, 0, $size['width'], $size['height']);
                    }
                } catch (\Exception $e) {
                    \Log::error('Failed to merge report PDF: '.$sourcePath, ['error' => $e->getMessage()]);
                }
            }
        }

        if ($pdf->getNumPages() === 0) {
            abort(400, 'Reports could not be processed. This often happens if the uploaded PDF is encrypted or password-protected.');
        }

        return response($pdf->Output('merged_report_'.$order_id.'.pdf', 'S'))
            ->header('Content-Type', 'application/pdf');
    }
}
