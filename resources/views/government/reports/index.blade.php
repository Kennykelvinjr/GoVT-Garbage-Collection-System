@extends('layouts.vertical')

@push('head-script')
    <script src="{{ asset('assets/js/components/tables/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/js/components/forms/selects/select2.min.js') }}"></script>
@endpush

@push('head-scriptTwo')
    <script src="{{ asset('assets/js/pages/datatables_basic.js') }}"></script>
    <script src="{{ asset('assets/js/pages/form_select2.js') }}"></script>
@endpush

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Reports</h3>
            <small class="text-muted">System reports will be displayed here.</small>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped datatable-basic">
                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Report Name</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>1</th>
                        <td>Monthly Collection Report</td>
                        <td>2023-10-01</td>
                        <td><button class="btn btn-sm btn-primary" title="View"><i class="ph-info"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
