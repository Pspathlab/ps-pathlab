<div class="card">
    <div class="card-body">
        <h6 class="mb-3">Test Status Details</h6>

        <table class="table table-bordered align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Test Name</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Sample</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tests as $i => $test)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $test->test_name }}</td>
                        <td>{{ $test->department_name }}</td>
                        <td>
                            <span class="badge 
                                @switch(strtolower($test->test_status))
                                    @case('approved') bg-success @break
                                    @case('hold') bg-danger @break
                                    @case('pending') bg-warning @break
                                    @default bg-secondary
                                @endswitch
                            ">
                                {{ ucfirst(strtolower($test->test_status)) }}
                            </span>
                        </td>
                        <td>{{ $test->sample_status ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
