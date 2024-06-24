@extends('layouts.main')

@section('content')

<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-folder px-2"></i>{{ __('Records Manager') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'records-manager') ? 'active' : ''}}">
                        {{ __('Records Manager') }}
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-alphamed text-white">
                        <h3 class="card-title font-weight-bold">Records Filter</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <form action="{{ route('records_manager.filter') }}" method="GET" id="filter-form">
                            @csrf

                            <div class="row">
                                <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="patient-first-name" class="col-form-label p-0">Patient First Name:</label>
                                    <input type="text" id="patient-first-name" name="patient_first_name" class="form-control"
                                        value="{{old('patient_first_name')}}" placeholder="Patient First Name">
                                </div>

                                <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="patient-last-name" class="col-form-label p-0">Patient Last Name:</label>
                                    <input type="text" id="patient-last-name" name="patient_last_name" class="form-control"
                                        value="{{old('patient_last_name')}}" placeholder="Patient Last Name">
                                </div>

                                <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="clinic" class="col-form-label p-0">Clinic:</label>
                                    <select name="clinic" id="clinic" class="form-control">
                                        <option disabled selected>Select the place of clinic</option>
                                        @if ($owner)
                                            @foreach ($owner->clinic as $item)
                                                <option @selected(old('clinic') === $item) value="{{$item}}">{{$item}}</option>
                                            @endforeach
                                        @else
                                            <option disabled>No owner details yet. please add</option>
                                        @endif
                                    </select>
                                </div>

                                <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="name_of_physician" class="col-form-label p-0">Name of Physician:</label>
                                    <select name="name_of_physician" id="name_of_physician" class="form-control">
                                        <option disabled selected>Select the name of physician</option>
                                        @if ($physicians)
                                            @foreach ($physicians as $item)
                                                <option @selected(old('name_of_physician') === $item) value="{{$item}}">{{$item}}</option>
                                            @endforeach
                                        @else
                                            <option disabled>No physician found. please add</option>
                                        @endif
                                    </select>
                                </div>

                                <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="type_of_transaction" class="col-form-label p-0">Type of Transaction:</label>
                                    <select name="type_of_transaction" id="type_of_transaction" class="form-control">
                                        <option disabled selected>Select the type of transaction</option>
                                        <option @selected(old('type_of_transaction') === 'NC') value="NC">NC</option>
                                        <option @selected(old('type_of_transaction') === 'Cash') value="Cash">Cash</option>
                                        <option @selected(old('type_of_transaction') === 'GCash') value="GCash">GCash</option>
                                        @foreach ($typeOfTransaction as $item)
                                            <option @selected(old('type_of_transaction') === $item) value="{{$item}}">{{$item}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="date_from" class="col-form-label p-0">Dates Covered From:</label>
                                    <input type="text" id="date_from" name="date_from" class="form-control" 
                                        value="{{old('date_from')}}" placeholder="MM/DD/YYYY">
                                </div>

                                <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="date_to" class="col-form-label p-0">To:</label>
                                    <input type="text" id="date_to" name="date_to" class="form-control" 
                                        value="{{old('date_to')}}" placeholder="MM/DD/YYYY">
                                </div>

                                {{-- <div class="col-lg-3 col-sm-12 mb-2">
                                    <label for="type_of_record" class="col-form-label p-0">Type of Record:</label>
                                    <select name="type_of_record" id="type_of_record" class="form-control">
                                        <option disabled>Select the type of record</option>
                                        <option value="Visiting Record">Visiting Record</option>
                                        <option value="Laboratory Record">Laboratory Record</option>
                                        <option value="Prescriptions">Prescriptions</option>
                                        <option value="Laboratory Request">Laboratory Request</option>
                                        <option value="Medical Certificate (Out-Patient)">Medical Certificate (Out-Patient)</option>
                                        <option value="Medical Certificate (In-Patient)">Medical Certificate (In-Patient)</option>
                                        <option value="Referral Forms">Referral Forms</option>
                                        <option value="Admitting Orders">Admitting Orders</option>
                                        <option value="Procedure Form">Procedure Form</option>
                                        <option value="Operative Technique">Operative Technique</option>
                                        <option value="Medical Clearance">Medical Clearance</option>
                                        <option value="Clinical Abstract">Clinical Abstract</option>
                                        <option selected value="Billings">Billings</option>
                                    </select>
                                </div> --}}
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-sm btn-success mx-1" form="filter-form">
                                    Apply Filter
                                </button>
                                <button type="button" class="btn btn-sm btn-danger mx-1" onclick="document.location.href=`{{route('records_manager.index')}}`">
                                    Reset Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-alphamed text-white">
                        <h3 class="card-title font-weight-bold">Records List</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2 justify-content-end">
                            <button type="button" class="btn btn-sm btn-primary" onclick="$('#reports-template').print('reports')">
                                <i class="fas fa-print mr-2"></i>
                                Print
                            </button>
                        </div>
                        <table id="records-table" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Age</th>
                                    <th>Clinic</th>
                                    <th>Transaction</th>
                                    <th>Date of Transaction</th>
                                    <th>Items</th>
                                    <th>Quantities</th>
                                    <th>Costs</th>
                                    <th>Amount</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (session()->has('billingRecords'))
                                    @foreach (session('billingRecords') as $item)
                                        <tr>
                                            <td class="align-middle">{{ $item->patient?->full_name }}</td>
                                            <td class="align-middle">{{ $item->patient?->age }}</td>
                                            <td class="align-middle">{{ $item->clinic }}</td>
                                            <td class="align-middle">{{ $item->patient?->type_of_transaction }}</td>
                                            <td class="align-middle">{{ $item->date_of_transaction?->format('m/d/Y') }}</td>
                                            <td class="align-middle">
                                                @foreach ($item->particulars['items'] as $record)
                                                    <span>{{$record}}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right">
                                                @foreach ($item->particulars['quantity'] as $record)
                                                    <span>{{$record}}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right">
                                                @foreach ($item->particulars['amount'] as $index => $record)
                                                    <span class="costs">{{ ($record / $item->particulars['quantity'][$index]) }}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right">
                                                @foreach ($item->particulars['amount'] as $index => $record)
                                                    <span class="costs">{{ $record }}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right costs">
                                                {{ array_sum($item->particulars['amount']) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    @foreach ($billingRecords as $item)
                                        <tr>
                                            <td class="align-middle">{{ $item->patient?->full_name }}</td>
                                            <td class="align-middle">{{ $item->patient?->age }}</td>
                                            <td class="align-middle">{{ $item->clinic }}</td>
                                            <td class="align-middle">{{ $item->patient?->type_of_transaction }}</td>
                                            <td class="align-middle">{{ $item->date_of_transaction?->format('m/d/Y') }}</td>
                                            <td class="align-middle">
                                                @foreach ($item->particulars['items'] as $record)
                                                    <span>{{$record}}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right">
                                                @foreach ($item->particulars['quantity'] as $record)
                                                    <span>{{$record}}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right">
                                                @foreach ($item->particulars['amount'] as $index => $record)
                                                    <span class="costs">{{ ($record / $item->particulars['quantity'][$index]) }}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right">
                                                @foreach ($item->particulars['amount'] as $index => $record)
                                                    <span class="costs">{{ $record }}</span><br>
                                                @endforeach
                                            </td>
                                            <td class="align-middle text-right costs">
                                                {{ array_sum($item->particulars['amount']) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('reports-template')
    
@endsection


@section('scripts')
<script type="module">
    $(function() {
        $('#date_from, #date_to').datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $('#records-table').DataTable({
            lengthChange: false,
            searching: false,
            //order: [],
            ordering: false
        })

        document.querySelectorAll('.costs').forEach(element => {
            element.innerText = formatter.format(element.innerText)
        });
    })
</script>
@endsection


{{-- <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-alphamed text-light py-2">
                    <h6 class="text-center m-0">Collections Window</h6>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-2">
                            <span>Set Condition:</span>
                        </div>
                        <div class="col-10">
                            <div class="row align-items-center mb-2">
                                <div class="col-6">
                                    <span class="mr-3">Type of Patient:</span>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        Out-Patient
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        In-Patient
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark px-4">
                                        All
                                    </button>
                                </div>
                                <div class="col-6 form-inline">
                                    <span class="col-2">Set Date:</span>
                                    <div class="col-5 input-group input-group-sm">
                                        <input type="text" class="form-control form-control-sm" placeholder="mm/dd/yyyy">
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-5 input-group input-group-sm">
                                        <input type="text" class="form-control form-control-sm" placeholder="mm/dd/yyyy">
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row align-items-center mb-2">
                                <div class="col-6">
                                    <span class="mr-3">Transaction:</span>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        Cash
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        HMO / Deferred
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark px-4">
                                        All
                                    </button>
                                </div>
                                <div class="col-6">
                                    <span class="mr-3">Type of Item:</span>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        Services
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        Goods
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark px-4">
                                        All
                                    </button>
                                </div>
                            </div>
                            <div class="row align-items-center mb-2">
                                <div class="col-6 form-inline">
                                    <span class="col-4 px-0">If HMO, Type of HMO</span>
                                    <select id="" class="col-6 form-control form-control-sm">
                                        <option selected disabled>Select HMO</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <span class="mr-3">Status of Collections:</span>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        Settled
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark mr-3">
                                        Unsettled
                                    </button>
                                    <button type="button" class="btn btn-sm border-dark px-4">
                                        All
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card card-collection">
                                <div class="card-body pb-0">
                                    <div class="row g-4">
                                        <div class="col-2">
                                            <div>Type of Transaction:</div>
                                            <div>Type of Patients:</div>
                                            <div>Date:</div>
                                        </div>
                                        <div class="col-4">
                                            <div>HMO, Medicard</div>
                                            <div>Out-Patient</div>
                                            <div>May 1, 2024 to May 31, 2024</div>
                                        </div>
                                        <div class="col-2">
                                            <div>Type of Item:</div>
                                            <div>Status of Collection:</div>
                                        </div>
                                        <div class="col-4">
                                            <div>All</div>
                                            <div>Unsettled</div>
                                        </div>
                                    </div>
                                    <div class="row mt-5">
                                        <table class="table table-bordered table-striped table-hover card-out-patient">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Transaction</th>
                                                    <th>Type of Patient</th>
                                                    <th>Type of Item</th>
                                                    <th>Qty</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Cost</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $sample = [1, 2, 5, 1];
                                                    $total = 0;
                                                @endphp
                                                @foreach (range(1, 4) as $index => $item)
                                                    <tr>
                                                        <td>{{ $index + 1 }} Juan Dela Cruz</td>
                                                        <td>HMO, Medicard</td>
                                                        <td>OPD</td>
                                                        <td>Service (Consultation)</td>
                                                        <td>{{ $sample[$index] }}</td>
                                                        <td>May {{ rand(1, 31) }}, 2024</td>
                                                        <td>Unsettled</td>
                                                        <td>&#8369; 700.00</td>
                                                        <td>&#8369; @php $total += $sample[$index] * 700 @endphp {{ number_format(($sample[$index] * 700), 2, '.', ',') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr class="font-weight-bold">
                                                    <td>Total</td>
                                                    <td colspan="7"></td>
                                                    <td>&#8369; {{ number_format($total, 2, '.', ',') }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <div class="row">
                                            <button type="button" class="btn btn-sm btn-dark w-auto ml-2">
                                                <i class="fas fa-plus px-1"></i>
                                                Add Diagnosis
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer pt-0 d-flex justify-content-end">
                                    <button type="button" class="btn btn-sm btn-primary w-auto mx-1">
                                        <i class="fas fa-eye px-1"></i>
                                        Preview
                                    </button>
                                    <button type="button" class="btn btn-sm btn-primary w-auto mx-1">
                                        <i class="fas fa-print px-1"></i>
                                        Print
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success w-auto mx-1">
                                        <i class="fas fa-check px-1"></i>
                                        Save
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger w-auto mx-1">
                                        <i class="fas fa-arrow-left px-1"></i>
                                        Back
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}