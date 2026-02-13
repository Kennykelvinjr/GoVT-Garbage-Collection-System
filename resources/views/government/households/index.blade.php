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
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="card-title mb-0">Households</h3>
                <small class="text-muted">Manage households and view payment history.</small>
            </div>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createHouseholdModal">
                Add Household
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped datatable-basic">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Address</th>
                            <th>Street</th>
                            <th>Company</th>
                            <th>Payments Count</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($households as $household)
                            <tr>
                                <td>{{ $household->id }}</td>
                                <td>{{ $household->address }}</td>
                                <td>{{ $household->street->name }}</td>
                                <td>{{ $household->company->name }}</td>
                                <td>
                                    <a href="#" data-bs-toggle="modal"
                                        data-bs-target="#paymentsModal{{ $household->id }}">
                                        {{ $household->payments->count() }}
                                    </a>
                                </td>
                                <td class="d-flex align-items-center gap-1">
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#paymentsModal{{ $household->id }}" title="View Payment History">
                                        <i class="ph-info"></i>
                                    </button>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editHouseholdModal{{ $household->id }}" title="Edit Details"><i
                                            class="ph-pencil"></i></button>
                                    <form action="{{ route('government.households.destroy', $household->id) }}"
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="event.preventDefault(); const form = this.closest('form'); askConfirmation('Are you sure you want to delete this household?').then((confirmed) => { if (confirmed) form.submit(); });"
                                            title="Delete Household"><i class="ph-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createHouseholdModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Household</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('government.households.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Street</label>
                            <select name="street_id" class="form-control select" required>
                                <option value="">Select Street</option>
                                @foreach ($streets as $street)
                                    <option value="{{ $street->id }}">{{ $street->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Company</label>
                            <select name="company_id" class="form-control select" required>
                                <option value="">Select Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('modal')
        @foreach ($households as $household)
            <div class="modal fade" id="editHouseholdModal{{ $household->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Household</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('government.households.update', $household->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control select"
                                        value="{{ $household->address }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Street</label>
                                    <select name="street_id" class="form-control select" required>
                                        @foreach ($streets as $street)
                                            <option value="{{ $street->id }}"
                                                {{ $household->street_id == $street->id ? 'selected' : '' }}>
                                                {{ $street->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Company</label>
                                    <select name="company_id" class="form-control select" required>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}"
                                                {{ $household->company_id == $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="modal fade" id="paymentsModal{{ $household->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Payment History - {{ $household->address }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if ($household->payments->isEmpty())
                                <p class="text-muted mb-0">No payment records found for this household.</p>
                            @else
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Collected By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($household->payments as $payment)
                                            <tr>
                                                <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                                <td>{{ number_format($payment->amount, 2) }}</td>
                                                <td>{{ $payment->creator->name ?? 'N/A' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endpush
@endsection
