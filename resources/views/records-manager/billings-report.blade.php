@extends('layouts.main')

@section('content')

<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file px-2"></i>{{ __('Billing Information') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'billings-report') ? 'active' : ''}}">
                        {{ __('Billing Information') }}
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
                        <h3 class="card-title font-weight-bold">Billings Filter</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool text-white" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="card-body">
                        <form id="billings-filter" action="{{ route('records_manager.billing_filter') }}" method="GET" class="row">
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="first_name" class="col-form-label">Patient First Name</label>
                                <input type="text" id="first_name" name="first_name" class="form-control" value="{{old('first_name')}}" placeholder="Patient First Name">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="last_name" class="col-form-label">Patient Last Name</label>
                                <input type="text" id="last_name" name="last_name" class="form-control" value="{{old('last_name')}}" placeholder="Patient Last Name">
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-12">
                                <label for="type_of_transaction" class="col-form-label">Type of Transaction:</label>
                                <select name="type_of_transaction" id="type_of_transaction" class="form-control">
                                    <option disabled selected>Select the type of transaction</option>
                                    <option @selected(old('type_of_transaction') === 'NC') value="NC">NC</option>
                                    <option @selected(old('type_of_transaction') === 'Cash') value="Cash">Cash</option>
                                    <option @selected(old('type_of_transaction') === 'GCash') value="GCash">GCash</option>
                                    @if (!$patientData['typeOfTransaction']->isEmpty())
                                        <option @selected(old('type_of_transaction') === 'All HMO') value="All HMO">All HMO</option>
                                        @foreach ($patientData['typeOfTransaction'] as $item)
                                            <option @selected(old('type_of_transaction') === $item) value="{{$item}}">{{$item}}</option>
                                        @endforeach
                                    @else
                                        <option disabled >No Particular HMO record yet</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="from" class="col-form-label">Date From</label>
                                <input type="text" id="from" name="from" class="form-control" value="{{old('from')}}" placeholder="MM/DD/YYYY">
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-12">
                                <label for="to" class="col-form-label">Date To</label>
                                <input type="text" id="to" name="to" class="form-control" value="{{old('to')}}" placeholder="MM/DD/YYYY">
                            </div>
                        </form>
                        <div class="row mt-3 justify-content-end">
                            <button type="button" class="btn btn-sm btn-danger mr-2" onclick="document.location = `{{ route('records_manager.billings') }}`">
                                Reset Filter
                            </button>
                            <button type="submit" class="btn btn-sm btn-primary" form="billings-filter">
                                Apply Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-alphamed text-white">
                        <h3 class="card-title font-weight-bold">Billings Filter Result</h3>
                    </div>
                        
                    <div class="card-body">
                        <div class="row mb-2 justify-content-end">
                            <button type="button" class="btn btn-sm btn-primary mr-2" onclick="toExcel('{{\Carbon\Carbon::now()->format('m-d-Y')}}')">
                                <i class="fas fa-print mr-2"></i>
                                Excel
                            </button>
                            <button type="button" class="btn btn-sm btn-primary" onclick="$('#medication-template').print('reports')">
                                <i class="fas fa-print mr-2"></i>
                                Print
                            </button>
                        </div>

                        @include('records-manager.partials.billing')
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@include('records-manager.partials.billing-template')

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#records-table').DataTable({
            searching: false,
            lengthChange: false,
            ordering: false,
            dom: 'Bftip',
            buttons: [
                'excel',
            ]
        })
        
        $(['#from', '#to'].toString()).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $('.dt-buttons').addClass('d-none')

        document.querySelectorAll('.amounts').forEach(element => {
            element.innerText = formatter.format(element.innerText)
        })
    })

    function toExcel(date) {
        var wb = XLSX.utils.table_to_book(document.getElementById("records-table"));
        XLSX.writeFile(wb, `billing-reports-${date}.xlsx`);
    }
</script>
@endsection