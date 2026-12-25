<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Doctors List</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 6mm 8mm 6mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 8px;
            line-height: 1.25;
            color: #000;
            margin: 0;
            padding: 0;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        h2 {
            text-align: center;
            font-size: 14px;
            margin: 0 0 8px 0;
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
            border: 1px solid #777;
            padding: 3px 2px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word;
            word-break: break-word;
            overflow-wrap: break-word;
        }
        th {
            background-color: #eaeaea;
            font-weight: bold;
            font-size: 8px;
        }
        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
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
                    <td>{{ $doctor->dob }}</td>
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
