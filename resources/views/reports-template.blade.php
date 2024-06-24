<div id="reports-template" style="display: none;">
    <table class="table table-bordered border-dark table-sm nowrap">
        <thead class="table-dark">
            <tr class="text-center">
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
                    <tr class="text-center">
                        <td class="align-middle">{{ $item->patient?->full_name }}</td>
                        <td class="align-middle">{{ $item->patient?->age }}</td>
                        <td class="align-middle">{{ $item->clinic }}</td>
                        <td class="align-middle">{{ $item->patient?->type_of_transaction }}</td>
                        <td class="align-middle">{{ $item->date_of_transaction?->format('m/d/Y') }}</td>
                        <td class="align-middle">
                            @foreach ($item->particulars['items'] as $index => $record)
                                <span>{{$record}}</span><br>
                            @endforeach
                        </td>
                        <td class="align-middle">
                            @foreach ($item->particulars['quantity'] as $record)
                                <span>{{$record}}</span><br>
                            @endforeach
                        </td>
                        <td class="align-middle">
                            @foreach ($item->particulars['amount'] as $index => $record)
                                <span class="costs">{{ ($record / $item->particulars['quantity'][$index]) }}</span><br>
                            @endforeach
                        </td>
                        <td class="align-middle">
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
                    <tr class="text-center">
                        <td class="align-middle">{{ $item->patient?->full_name }}</td>
                        <td class="align-middle">{{ $item->patient?->age }}</td>
                        <td class="align-middle">{{ $item->clinic }}</td>
                        <td class="align-middle">{{ $item->patient?->type_of_transaction }}</td>
                        <td class="align-middle">{{ $item->date_of_transaction?->format('m/d/Y') }}</td>
                        <td class="align-middle">
                            @foreach ($item->particulars['items'] as $index => $record)
                                <span>{{$record}}</span><br>
                            @endforeach
                        </td>
                        <td class="align-middle">
                            @foreach ($item->particulars['quantity'] as $record)
                                <span>{{$record}}</span><br>
                            @endforeach
                        </td>
                        <td class="align-middle">
                            @foreach ($item->particulars['amount'] as $index => $record)
                                <span class="costs">{{ ($record / $item->particulars['quantity'][$index]) }}</span><br>
                            @endforeach
                        </td>
                        <td class="align-middle">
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