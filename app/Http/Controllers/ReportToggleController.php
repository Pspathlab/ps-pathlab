<?php

// app/Http/Controllers/ReportToggleController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BookingTest;
use App\Models\BookingTestItem;

class ReportToggleController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'record_id' => 'required|integer',
            'type' => 'nullable|string', // 'test' or 'package' (optional, we'll guess)
            'value' => 'required|boolean',
        ]);

        
        $recordId = $request->input('record_id');
        $type = $request->input('type'); // optional
        $value = (bool) $request->input('value');
      
        // If type provided, use it; otherwise try booking_test_items first then booking_tests
        if ($type === 'package') {
            dd($type);
            $item = BookingTestItem::find($recordId);
            if ($item) {
                $item->update(['remove_header_footer' => $value]);
                return response()->json(['ok' => true]);
            }
        } elseif ($type === 'test') {
            dd($type);
            $test = BookingTest::find($recordId);
            if ($test) {
                $test->update(['remove_header_footer' => $value]);
                return response()->json(['ok' => true]);
            }
        } else {
            // try booking_test_items first
            $item = BookingTestItem::find($recordId);
            if ($item) {
                $item->update(['remove_header_footer' => $value]);
                return response()->json(['ok' => true]);
            }
            $test = BookingTest::find($recordId);
            dd( $test);
            if ($test) {
                $test->update(['remove_header_footer' => $value]);
                return response()->json(['ok' => true]);
            }
        }


        return response()->json(['ok' => false, 'message' => 'Record not found'], 404);
    }
}
