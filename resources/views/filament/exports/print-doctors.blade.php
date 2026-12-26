<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Doctors List - Print</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 6mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            line-height: 1.3;
            color: #000;
            margin: 10px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        h2 {
            text-align: center;
            font-size: 16px;
            margin: 0 0 10px 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        th, td {
            border: 1px solid #888;
            padding: 4px 3px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }
        th {
            background-color: #efefef;
            font-weight: bold;
            font-size: 9px;
        }
        @media print {
            .print-btn-container { display: none !important; }
            body { margin: 0; }
            tr { page-break-inside: avoid; }
        }
        .print-btn {
            background: #0d6efd;
            color: white;
            border: none;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <div class="print-btn-container" style="text-align: right;">
        <button class="print-btn" onclick="window.print()">🖨 Print This Page</button>
    </div>

    <h2>Doctors List</h2>

    <table>
        <thead>
            <tr>
                <th style="width: 6%;">Dr. Name</th>
                <th style="width: 6%;">Email</th>
                <th style="width: 5%;">Phone</th>
                <th style="width: 3%;">Area Code</th>
                <th style="width: 3%;">Gender</th>
                <th style="width: 4%;">DOB</th>
                <th style="width: 5%;">Qualification</th>
                <th style="width: 5%;">Specialization</th>
                <th style="width: 4%;">Experience</th>
                <th style="width: 5%;">Reg. No.</th>
                <th style="width: 5%;">Medical Council</th>
                <th style="width: 5%;">Languages</th>
                <th style="width: 7%;">Address</th>
                <th style="width: 7%;">About</th>
                <th style="width: 6%;">Awards</th>
                <th style="width: 6%;">Memberships</th>
                <th style="width: 6%;">Prev. Hospitals</th>
                <th style="width: 4%;">Degree</th>
                <th style="width: 4%;">Medical Cert</th>
                <th style="width: 4%;">ID Proof</th>
                <th style="width: 4%;">Created By</th>
                <th style="width: 3%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($doctors as $doctor)
                <tr>
                    <td>{{ $doctor->name }}</td>
                    <td>{{ $doctor->email }}</td>
                    <td>{{ $doctor->phone }}</td>
                    <td>{{ $doctor->area_code }}</td>
                    <td>{{ $doctor->gender }}</td>
                    <td>{{ !empty($doctor->dob) ? \Carbon\Carbon::parse($doctor->dob)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $doctor->qualification }}</td>
                    <td>{{ $doctor->specialty?->name ?? $doctor->specialization }}</td>
                    <td>{{ $doctor->years_of_experience ? $doctor->years_of_experience . ' yrs' : '-' }}</td>
                    <td>{{ $doctor->medical_registration_no ?? '-' }}</td>
                    <td>{{ $doctor->registered_medical_council ?? '-' }}</td>
                    <td>{{ $doctor->languages_known ?? '-' }}</td>
                    <td>{{ $doctor->address ?? '-' }}</td>
                    <td>{{ Str::limit(strip_tags($doctor->about ?? '-'), 100) }}</td>
                    <td>{{ $doctor->awards ?? '-' }}</td>
                    <td>{{ $doctor->memberships ?? '-' }}</td>
                    <td>{{ $doctor->previous_hospitals ?? '-' }}</td>
                    <td>{{ $doctor->degree_certificate ? 'Yes' : 'No' }}</td>
                    <td>{{ $doctor->medical_certificate ? 'Yes' : 'No' }}</td>
                    <td>{{ $doctor->id_proof ? 'Yes' : 'No' }}</td>
                    <td>{{ $doctor->creator?->name ?? 'Admin' }}</td>
                    <td>{{ $doctor->status ? 'Active' : 'Inactive' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
