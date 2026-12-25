<div class="space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Patient & Booking Details Card --}}
        <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4 border border-gray-200 dark:border-gray-700 text-sm space-y-2">
            <h3 class="font-bold text-base text-primary-600 dark:text-primary-400 border-b border-gray-200 dark:border-gray-700 pb-2 flex items-center gap-2">
                <span>👤</span> Patient & Booking Info
            </h3>
            <div class="space-y-1.5 pt-1">
                <p><strong>Booking ID:</strong> <span class="font-mono font-semibold">{{ $record->order_id }}</span></p>
                <p><strong>UHID:</strong> <span class="font-mono font-semibold text-primary-600">{{ $record->uhid }}</span></p>
                <p><strong>Patient:</strong> {{ $record->patient_name }}</p>
                <p><strong>Age / Gender:</strong> {{ $record->age }} yrs / {{ ucfirst($record->gender) }}</p>
                <p><strong>Contact:</strong> {{ $record->mobile }}</p>
                <p><strong>Booking On:</strong> {{ \Carbon\Carbon::parse($record->created_at)->format('d-M-Y, h:i A') }}</p>
                <p><strong>Sample Type:</strong> {{ $record->sample_type }}</p>
                <p><strong>Priority:</strong> <span class="px-2 py-0.5 rounded text-xs font-bold {{ $record->priority === 'Urgent' ? 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' }}">{{ $record->priority ?? 'Normal' }}</span></p>
                <p><strong>Collection Instructions:</strong> {{ $labMapping->sample_collection_instructions ?? '-' }}</p>
                <p><strong>Sample Quantity:</strong> {{ $labMapping->volume ?? '-' }}</p>
                <p><strong>Test Preparation:</strong> {{ ucfirst($labMapping->test_preparation ?? '-') }}</p>  
                <p><strong>Performing Location:</strong> {{ $labMapping->performing_location ?? '-' }}</p>

                @if($record->report_uploaded_by)
                    <p class="pt-2 border-t border-gray-200 dark:border-gray-700">
                        <strong>Report Uploaded By:</strong>
                        {{ \App\Models\User::find($record->report_uploaded_by)?->name ?? 'Unknown' }}
                    </p>
                @endif

                @if($record->report_uploaded_at)
                    <p><strong>Report Uploaded At:</strong>
                        {{ \Carbon\Carbon::parse($record->report_uploaded_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                    </p>
                @endif

                @if($record->report_status)
                    <p><strong>Report Status:</strong>
                        <span class="font-semibold">{{ $record->report_status ?? '-' }}</span>
                    </p>
                @endif
                @if($record->report_approved_by)
                    <p><strong>Report Approved/Hold By:</strong>
                        {{ \App\Models\User::find($record->report_approved_by)?->name ?? 'Unknown' }}
                    </p>
                @endif

                @if($record->report_approved_at)
                    <p><strong>Report Approved/Hold At:</strong>
                        {{ \Carbon\Carbon::parse($record->report_approved_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Test & Laboratory Details Card --}}
        <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4 border border-gray-200 dark:border-gray-700 text-sm space-y-2">
            <h3 class="font-bold text-base text-primary-600 dark:text-primary-400 border-b border-gray-200 dark:border-gray-700 pb-2 flex items-center gap-2">
                <span>🧪</span> Test & Lab Info
            </h3>
            <div class="space-y-1.5 pt-1">
                <p><strong>Test:</strong> <span class="font-semibold">{{ $record->test_name }}</span></p>
                <p><strong>Test Status:</strong> <span class="font-semibold">{{ $record->test_status }}</span></p>
                <p><strong>Sample Status:</strong> <span class="font-semibold">{{ $record->sample_status ?? '-' }}</span></p>
                <p><strong>Test Code:</strong> {{ $labMapping->test_code ?? '-' }}</p>
                <p><strong>Test Type:</strong> {{ $labMapping->test_type ?? '-' }}</p>
                <p><strong>Lab Name:</strong> {{ $labName ?? '-' }}</p>
                <p><strong>Department:</strong> {{ $record->department_name }}</p>
                <p><strong>Sub Department:</strong> {{ $record->sub_department_name }}</p>
                <p><strong>TAT:</strong> {{ ucfirst($labMapping->tat ?? '-') }}</p>
                <p><strong>Age Group:</strong> {{ $labMapping->age_group ?? '-' }}</p>
                <p><strong>Method:</strong> {{ $labMapping->method ?? '-' }}</p>
                <p><strong>Special Instructions:</strong> {{ $labMapping->special_instructions ?? '-' }}</p>
                <p><strong>Container Name:</strong> {{ $labMapping->container_name ?? '-' }}</p>
                <p><strong>Sample Stability:</strong> {{ $labMapping->sample_stability ?? '-' }}</p>
                <p><strong>Applicable Gender:</strong> {{ $labMapping->applicable_gender ?? '-' }}</p>
                <p><strong>External Lab Name:</strong> {{ $labMapping->external_lab_name ?? '-' }}</p>  
                <p><strong>Remark:</strong> {{ $record->remark ?? '-' }}</p>           
            </div>
        </div>
    </div>

    {{-- Patient Documents --}}
    <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
        <h3 class="text-base font-bold mb-2 flex items-center gap-2">
            <span>📄</span> Patient Documents
        </h3>
        @if($documents->isEmpty())
            <p class="text-sm text-gray-500">No documents uploaded for this patient.</p>
        @else
            <ul class="space-y-1.5 text-sm">
                @foreach($documents as $doc)
                    <li class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('patient.documents.view', $doc->id) }}" target="_blank" class="text-primary-600 hover:underline font-medium">
                            📎 {{ $doc->name }}
                        </a>
                        @if($doc->created_at)
                            <span class="text-gray-500 text-xs">
                                ({{ \Carbon\Carbon::parse($doc->created_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A') }})
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Test Status History --}}
    <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
        <h3 class="text-base font-bold mb-2 flex items-center gap-2">
            <span>📊</span> Test Status History
        </h3>
        @if($statusLogs->isEmpty())
            <p class="text-sm text-gray-500">No status updates found for this test.</p>
        @else
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full text-xs sm:text-sm divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-100 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">#</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold">Updated By</th>
                            <th class="px-3 py-2 text-left font-semibold">Updated At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        @foreach($statusLogs as $index => $log)
                            <tr>
                                <td class="px-3 py-2 font-mono">{{ $index + 1 }}</td>
                                <td class="px-3 py-2 font-medium">{{ ucfirst($log['status']) }}</td>
                                <td class="px-3 py-2">{{ $log['updated_by'] }}</td>
                                <td class="px-3 py-2 text-gray-500">
                                    {{ \Carbon\Carbon::parse($log['updated_at'])->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- Re-Collection History --}}
    @if(!$recollectionLogs->isEmpty())
        <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <h3 class="text-base font-bold mb-2 flex items-center gap-2 text-amber-600 dark:text-amber-400">
                <span>🔄</span> Re-Collection History
            </h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full text-xs sm:text-sm divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-100 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">#</th>
                            <th class="px-3 py-2 text-left font-semibold">Remark</th>
                            <th class="px-3 py-2 text-left font-semibold">Re-Collected By</th>
                            <th class="px-3 py-2 text-left font-semibold">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        @foreach($recollectionLogs as $index => $log)
                            <tr>
                                <td class="px-3 py-2 font-mono">{{ $index + 1 }}</td>
                                <td class="px-3 py-2">{{ $log['remark'] }}</td>
                                <td class="px-3 py-2">{{ $log['user_name'] }}</td>
                                <td class="px-3 py-2 text-gray-500">
                                    {{ \Carbon\Carbon::parse($log['recollected_at'])->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Report Approval / Hold History --}}
    @if(!$approvalLogs->isEmpty())
        <div class="bg-gray-50 dark:bg-gray-800/60 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <h3 class="text-base font-bold mb-2 flex items-center gap-2 text-green-600 dark:text-green-400">
                <span>✅</span> Report Approval / Hold History
            </h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                <table class="min-w-full text-xs sm:text-sm divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-100 dark:bg-gray-700/50">
                        <tr>
                            <th class="px-3 py-2 text-left font-semibold">#</th>
                            <th class="px-3 py-2 text-left font-semibold">Status</th>
                            <th class="px-3 py-2 text-left font-semibold">Remark</th>
                            <th class="px-3 py-2 text-left font-semibold">Updated By</th>
                            <th class="px-3 py-2 text-left font-semibold">Date & Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        @foreach($approvalLogs as $index => $log)
                            <tr>
                                <td class="px-3 py-2 font-mono">{{ $index + 1 }}</td>
                                <td class="px-3 py-2 font-medium">{{ ucfirst($log['status']) }}</td>
                                <td class="px-3 py-2">{{ $log['remark'] ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $log['approved_by'] }}</td>
                                <td class="px-3 py-2 text-gray-500">
                                    {{ \Carbon\Carbon::parse($log['created_at'])->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
