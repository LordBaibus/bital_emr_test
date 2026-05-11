

<?php $__env->startSection('content'); ?>
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-file-invoice-dollar px-2"></i><?php echo e(__('Billings')); ?></h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>">
                            <?php echo e(__('Dashboard')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('patients.index')); ?>">
                            <?php echo e(__('Patients')); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item <?php echo e(str_contains(Request::path(), 'billings/view') ? 'active' : ''); ?>">
                        <?php echo e(__('Billings')); ?>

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
                <div class="card card-outline card-alphamed">
                    <div class="card-header py-2">
                        <button class="btn btn-sm btn-dark" 
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\Billing::class)): ?> data-toggle="modal" data-target="#new-billing-modal" <?php else: ?> onclick="noAccess()" <?php endif; ?>>
                            <i class="fas fa-plus-circle mx-1"></i>
                            <?php echo e(__('Add New Record')); ?>

                        </button>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', \App\Models\Patients\Billing::class)): ?>
                            <?php echo $__env->make('patients.billings.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        <?php endif; ?>
                        <a href="<?php echo e(session()->has('patient') ? route('patients.index') : route('billings.index')); ?>" class="btn btn-light rounded-circle py-1 float-right">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <div class="card-body ">
                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <span class="bg-alphamed text-white p-1 font-weight-bold" style="letter-spacing: 1px;">
                                    <span class="bg-dark p-1 text-uppercase">Patient:</span>
                                    <?php echo e($patient->full_name); ?>

                                    <span class="bg-dark p-1 text-uppercase">Age:</span>
                                    <?php echo e($patient->age); ?>

                                </span>
                            </div>
                        </div>
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Billing Number</th>
                                    <th>Date of Transaction</th>
                                    <th>Clinic</th>
                                    <th>Attending Physician</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $billings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            <?php echo e($record->billing_number); ?>

                                        </td>
                                        <td><?php echo e($record->date_of_transaction?->format('m/d/Y')); ?></td>
                                        <td><?php echo e($record->clinic); ?></td>
                                        <td><?php echo e($record->attending_physician); ?></td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button"  class="btn btn-primary btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> viewRecordModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view', $record)): ?> <?php echo $__env->make('patients.billings.view', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button"  class="btn btn-success btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> editRecordModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $record)): ?> <?php echo $__env->make('patients.billings.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button"  class="btn btn-danger btn-sm" 
                                            onclick="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> deleteRecordModal(<?php echo e($record->id); ?>) <?php else: ?> noAccess() <?php endif; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $record)): ?> <?php echo $__env->make('patients.billings.delete', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?> <?php endif; ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<?php if(session('status') === 'saved'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'New billing record has been saved!'
        })
    })
</script>
<?php elseif(session('status') === 'updated'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Billing record has been updated!'
        })
    })
</script>
<?php elseif(session('status') === 'deleted'): ?>
<script type="module">
    $(function() {
        Toast.fire({
            icon: 'success',
            text: 'Billing record has been deleted!'
        })
    })
</script>
<?php endif; ?>

<?php if($errors->has('store')): ?>
<script type="module">
    $(function() {
        $('#new-billing-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
<?php elseif($errors->has('update')): ?>
<script type="module">
    $(function() {
        const recordId = <?php echo e($errors->first('update')); ?>

        $(`#edit-billing-modal-${recordId}`).modal('show')
        
        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
<?php endif; ?>

<script type="module">
    $(function() {
        document.querySelectorAll('.view-amount').forEach(element => {
            element.innerText = formatter.format(element.innerText)
        })
        document.querySelector('#total').innerText = formatter.format(0)

        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 4,}]
        })

        $('#new-billing-modal').on('shown.bs.modal', function() {
            const serviceTable = document.querySelector('#service-table').getElementsByTagName('tbody')[0]

            while (serviceTable.firstChild) {
                serviceTable.removeChild(serviceTable.firstChild)
            }

            $.ajax({
                url: '/get-services',
                type: 'GET',
                success: function(data) {
                    data.forEach(element => {
                        let rowNum = serviceTable.rows.length
                        let newRow = serviceTable.insertRow(rowNum)

                        let currentCell = newRow.insertCell(-1)
                        currentCell.innerText = element.name

                        currentCell = newRow.insertCell(-1)
                        currentCell.classList.add('text-right')
                        currentCell.innerText = formatter.format(element.amount);
                    });
                }
            })

            const goodsTable = document.querySelector('#goods-table').getElementsByTagName('tbody')[0]

            while (goodsTable.firstChild) {
                goodsTable.removeChild(goodsTable.firstChild)
            }

            $.ajax({
                url: '/get-goods',
                type: 'GET',
                success: function(data) {
                    data.forEach(element => {
                        let rowNum = goodsTable.rows.length
                        let newRow = goodsTable.insertRow(rowNum)

                        let currentCell = newRow.insertCell(-1)
                        currentCell.innerText = element.name

                        currentCell = newRow.insertCell(-1)
                        currentCell.classList.add('text-right')
                        currentCell.innerText = formatter.format(element.amount);
                    });
                }
            })

        })

        $('#date-billing').datepicker({
            changeYear: true,
            changeMonth: true,
        })

        $(document).on('show.bs.modal', '.modal', function (event) {
            var zIndex = 1040 + (10 * $('.modal:visible').length);
            $(this).css('z-index', zIndex);
            setTimeout(function() {
                $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
            }, 0);
        });

        //console.log(Number(value1.replace(/[^0-9.-]+/g, '')) + Number(value2.replace(/[^0-9.-]+/g, '')))

        

    })
</script>
<script>
    //Saving new billing record
    function sendNewBilling() {
        const newBillingForm = $('#new-billing-form')

        newBillingForm.validate({
            errorPlacement: $.noop
        })
        
        if(newBillingForm.valid()) {
            setInputsBeforeSubmit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    //updating billing record
    function sendUpdateBilling(recordId) {
        const updateBillingForm = $(`#edit-billing-form-${recordId}`)

        updateBillingForm.validate({
            errorPlacement: $.noop
        })

        if(updateBillingForm.valid()) {
            setUpdateInputsBeforeSubmit(recordId)
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    //view record modal
    function viewRecordModal(recordId) {
        $(`#view-billing-modal-${recordId}`).modal('show')
    }

    //edit record modal
    function editRecordModal(recordId) {
        $(`#edit-billing-modal-${recordId}`).modal('show')

        $(`#date-billing-${recordId}`).datepicker({
            changeYear: true,
            changeMonth: true,
        })

        const serviceTable = document.querySelector(`#service-table-${recordId}`).getElementsByTagName('tbody')[0]

        while (serviceTable.firstChild) {
            serviceTable.removeChild(serviceTable.firstChild)
        }
        
        axios({
            method: 'get',
            url: '/get-services',
        }).then(function(response) {
            response.data.forEach(element => {
                let rowNum = serviceTable.rows.length
                let newRow = serviceTable.insertRow(rowNum)

                let currentCell = newRow.insertCell(-1)
                currentCell.innerText = element.name

                currentCell = newRow.insertCell(-1)
                currentCell.classList.add('text-right')
                currentCell.innerText = formatter.format(element.amount)
            })
        })

        const goodsTable = document.querySelector(`#goods-table-${recordId}`).getElementsByTagName('tbody')[0]

        while (goodsTable.firstChild) {
            goodsTable.removeChild(goodsTable.firstChild)
        }

        axios({
            method: 'get',
            url: '/get-goods',
        }).then(function(response) {
            response.data.forEach(element => {
                let rowNum = goodsTable.rows.length
                let newRow = goodsTable.insertRow(rowNum)

                let currentCell = newRow.insertCell(-1)
                currentCell.innerText = element.name

                currentCell = newRow.insertCell(-1)
                currentCell.classList.add('text-right')
                currentCell.innerText = formatter.format(element.amount);
            });
        })

        const particularsTable = document.querySelector(`#particulars-table-${recordId}`).getElementsByTagName('tbody')[0]
        
        while (particularsTable.firstChild) {
            particularsTable.removeChild(particularsTable.firstChild)
        }

        let rowNumber = 1;

        axios({
            method: 'get',
            url: `/get-particulars-of-billing-record/${recordId}`
        }).then(function(response) {

            response.data.items.forEach((element, index) => {
                let rowNum = particularsTable.rows.length
                let newRow = particularsTable.insertRow(rowNum)
                newRow.id = `edit_${recordId}_row_${rowNumber}`

                let currentCell = newRow.insertCell(-1)
                currentCell.id = `edit_${recordId}_item_${rowNumber}`
                currentCell.innerText = element

                currentCell = newRow.insertCell(-1)
                currentCell.id = `edit_${recordId}_description_${rowNumber}`
                currentCell.innerText = response.data.descriptions[index]

                let qtyInput = document.createElement('input')
                qtyInput.type = 'text'
                qtyInput.id = `edit_${recordId}_qty_${rowNumber}`
                qtyInput.setAttribute('style', 'text-align: right;')
                qtyInput.setAttribute('class', 'form-control form-control-sm')
                qtyInput.setAttribute('oninput', `editQuantityInput(${recordId}, ${rowNumber})`)
                qtyInput.value = response.data.quantity[index]

                currentCell = newRow.insertCell(-1)
                currentCell.classList.add('col-1')
                currentCell.appendChild(qtyInput)

                let amountInput = document.createElement('input')
                amountInput.type = 'text'
                amountInput.id = `edit_${recordId}_amount_${rowNumber}`
                amountInput.setAttribute('style', 'text-align: right;')
                amountInput.setAttribute('class', 'form-control form-control-sm col-12')
                amountInput.setAttribute('readonly', '')
                amountInput.placeholder = response.data.amount[index] / response.data.quantity[index]
                amountInput.value = formatter.format(response.data.amount[index])

                currentCell = newRow.insertCell(-1)
                currentCell.classList.add('col-3')
                currentCell.appendChild(amountInput)
                
                let minusIcon = document.createElement('i')
                minusIcon.setAttribute('class', 'fas fa-minus')

                let minusBtn = document.createElement('button')
                minusBtn.setAttribute('type', 'button')
                minusBtn.setAttribute('onclick', `editMinusQuantity(${recordId}, ${rowNumber})`)
                minusBtn.setAttribute('class', 'btn btn-sm btn-secondary mr-1')
                minusBtn.setAttribute('title', 'Decrease Quantity')
                minusBtn.appendChild(minusIcon)

                let plusIcon = document.createElement('i')
                plusIcon.setAttribute('class', 'fas fa-plus')

                let plusBtn = document.createElement('button')
                plusBtn.setAttribute('type', 'button')
                plusBtn.setAttribute('onclick', `editPlusQuantity(${recordId}, ${rowNumber})`)
                plusBtn.setAttribute('class', 'btn btn-sm btn-secondary mr-1')
                plusBtn.setAttribute('title', 'Increase Quantity')
                plusBtn.appendChild(plusIcon)

                let deleteIcon = document.createElement('i')
                deleteIcon.setAttribute('class', 'fas fa-trash')

                let deleteBtn = document.createElement('button')
                deleteBtn.setAttribute('type', 'button')
                deleteBtn.setAttribute('onclick', `editDeleteParticular(${recordId}, ${rowNumber})`)
                deleteBtn.setAttribute('class', 'btn btn-sm btn-danger')
                deleteBtn.setAttribute('title', 'Delete Particular')
                deleteBtn.appendChild(deleteIcon)
                
                currentCell = newRow.insertCell(-1)
                currentCell.setAttribute('class', 'text-center nowrap')
                currentCell.appendChild(plusBtn)
                currentCell.appendChild(minusBtn)
                currentCell.appendChild(deleteBtn)

                rowNumber++

                const amountInputs = document.querySelector(`#particulars-table-${recordId} tbody`).querySelectorAll(`input[id*="edit_${recordId}_amount_"]`)

                let totalAmount = 0

                for (let index = 0; index < amountInputs.length; index++) {
                    totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
                }

                document.querySelector(`#total-${recordId}`).innerText = formatter.format(totalAmount)
            })
        })
    }

    //delete record modal
    function deleteRecordModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this billing record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-billing-form-${recordId}`).submit()
            }
        })
    }

    //open particulars modal for new record
    function openParticularsModal() {
        $('#add-particulars').modal('show')

        const serviceTableParticulars = document.querySelector('#particulars-service-table').getElementsByTagName('tbody')[0]
        const goodsTableParticulars = document.querySelector('#particulars-goods-table').getElementsByTagName('tbody')[0]

        while (serviceTableParticulars.firstChild) {
            serviceTableParticulars.removeChild(serviceTableParticulars.firstChild)
        }

        while (goodsTableParticulars.firstChild) {
            goodsTableParticulars.removeChild(goodsTableParticulars.firstChild)
        }

        $.ajax({
            url: '/get-services',
            type: 'GET',
            success: function(data) {
                data.forEach(element => {
                    let divElement = document.createElement('div')
                    divElement.setAttribute('class', 'form-check')

                    let checkInput = document.createElement('input')
                    checkInput.type = 'checkbox'
                    checkInput.id = `service_${element.id}`
                    checkInput.name = `service_${element.id}`
                    checkInput.classList.add('form-check-input')
                    checkInput.value = element.id

                    let nameLabel = document.createElement('label')
                    nameLabel.setAttribute('class', 'form-check-label')
                    nameLabel.setAttribute('for', checkInput.id)
                    nameLabel.innerText = element.name

                    let amountLabel = document.createElement('label')
                    amountLabel.setAttribute('class', 'form-check-label')
                    amountLabel.setAttribute('for', checkInput.id)
                    amountLabel.innerText = formatter.format(element.amount)

                    divElement.appendChild(checkInput)

                    let rowNum = serviceTableParticulars.rows.length
                    let newRow = serviceTableParticulars.insertRow(rowNum)

                    let currentCell = newRow.insertCell(-1)
                    currentCell.classList.add('text-center')
                    currentCell.appendChild(divElement)

                    currentCell = newRow.insertCell(-1)
                    currentCell.appendChild(nameLabel)

                    currentCell = newRow.insertCell(-1)
                    currentCell.appendChild(amountLabel)
                });
            }
        })

        $.ajax({
            url: '/get-goods',
            type: 'GET',
            success: function(data) {
                data.forEach(element => {
                    let divElement = document.createElement('div')
                    divElement.setAttribute('class', 'form-check')

                    let checkInput = document.createElement('input')
                    checkInput.type = 'checkbox'
                    checkInput.id = `goods_${element.id}`
                    checkInput.name = `goods_${element.id}`
                    checkInput.classList.add('form-check-input')
                    checkInput.value = element.id

                    let nameLabel = document.createElement('label')
                    nameLabel.setAttribute('class', 'form-check-label')
                    nameLabel.setAttribute('for', checkInput.id)
                    nameLabel.innerText = element.name

                    let amountLabel = document.createElement('label')
                    amountLabel.setAttribute('class', 'form-check-label')
                    amountLabel.setAttribute('for', checkInput.id)
                    amountLabel.innerText = formatter.format(element.amount)

                    divElement.appendChild(checkInput)

                    let rowNum = goodsTableParticulars.rows.length
                    let newRow = goodsTableParticulars.insertRow(rowNum)

                    let currentCell = newRow.insertCell(-1)
                    currentCell.classList.add('text-center')
                    currentCell.appendChild(divElement)

                    currentCell = newRow.insertCell(-1)
                    currentCell.appendChild(nameLabel)

                    currentCell = newRow.insertCell(-1)
                    currentCell.appendChild(amountLabel)
                });
            }
        })

    }

    //add particulars for new record
    let rowNumber = 1;
    function addParticulars() {
        let particularsData = {
            services: [],
            goods: []
        }

        const serviceTableParticularsCheckbox = document.querySelector('#particulars-service-table').getElementsByTagName('tbody')[0].querySelectorAll('input[type="checkbox"]')
        const goodsTableParticularsCheckbox = document.querySelector('#particulars-goods-table').getElementsByTagName('tbody')[0].querySelectorAll('input[type="checkbox"]')

        const serviceTableCheckboxes = Array.from(serviceTableParticularsCheckbox).some(x => x.checked)
        const goodsTableCheckboxes = Array.from(goodsTableParticularsCheckbox).some(x => x.checked)

        if(!serviceTableCheckboxes && !goodsTableCheckboxes) {
            document.querySelector('#particulars-feedback').innerText = 'Please check atleast one checkbox from services or goods.'
            document.querySelector('#particulars-feedback').style.display = 'block'
        } else {
            document.querySelector('#particulars-feedback').innerText = ''
            document.querySelector('#particulars-feedback').style.display = 'none'

            serviceTableParticularsCheckbox.forEach(element => {
                if(element.checked) {
                    particularsData.services.push(element.value)
                }
            })

            goodsTableParticularsCheckbox.forEach(element => {
                if(element.checked) {
                    particularsData.goods.push(element.value)
                }
            })

            $.ajax({
                url: '/get-particulars',
                type: 'GET',
                data: particularsData,
                success: function(response) {
                    const particularsTable = document.querySelector('#particulars-table').getElementsByTagName('tbody')[0]

                    response.forEach((element, index) => {
                        let rowNum = particularsTable.rows.length
                        let newRow = particularsTable.insertRow(rowNum)
                        newRow.id = `row_${rowNumber}`

                        let currentCell = newRow.insertCell(-1)
                        currentCell.id = `item_${rowNumber}`
                        currentCell.innerText = element.name

                        currentCell = newRow.insertCell(-1)
                        currentCell.id = `description_${rowNumber}`
                        currentCell.innerText = element.description
                           currentCell.style.width = '30%';

                        let qtyInput = document.createElement('input')
                        qtyInput.type = 'text'
                        qtyInput.id = `qty_${rowNumber}`
                        qtyInput.setAttribute('style', 'text-align: right;')
                        qtyInput.setAttribute('class', 'form-control form-control-sm')
                        qtyInput.setAttribute('oninput', `quantityInput(${rowNumber})`)
                        qtyInput.value = 1
                     

                        currentCell = newRow.insertCell(-1)
                        currentCell.classList.add('col-1')
                        currentCell.appendChild(qtyInput)
                        

                        let amountInput = document.createElement('input')
                        amountInput.type = 'text'
                        amountInput.id = `amount_${rowNumber}`
                        amountInput.setAttribute('style', 'text-align: right;')
                        amountInput.setAttribute('class', 'form-control form-control-sm col-11')
                        amountInput.setAttribute('readonly', '')
                        amountInput.placeholder = element.amount
                        amountInput.value = formatter.format(element.amount)

                        currentCell = newRow.insertCell(-1)
                        currentCell.classList.add('col-1')
                        currentCell.appendChild(amountInput)
                    
                        
                        let minusIcon = document.createElement('i')
                        minusIcon.setAttribute('class', 'fas fa-minus')

                        let minusBtn = document.createElement('button')
                        minusBtn.setAttribute('type', 'button')
                        minusBtn.setAttribute('onclick', `minusQuantity(${rowNumber})`)
                        minusBtn.setAttribute('class', 'btn btn-sm btn-secondary mr-1')
                        minusBtn.setAttribute('title', 'Decrease Quantity')
                        minusBtn.appendChild(minusIcon)

                        let plusIcon = document.createElement('i')
                        plusIcon.setAttribute('class', 'fas fa-plus')

                        let plusBtn = document.createElement('button')
                        plusBtn.setAttribute('type', 'button')
                        plusBtn.setAttribute('onclick', `plusQuantity(${rowNumber})`)
                        plusBtn.setAttribute('class', 'btn btn-sm btn-secondary mr-1')
                        plusBtn.setAttribute('title', 'Increase Quantity')
                        plusBtn.appendChild(plusIcon)
                     

                        let deleteIcon = document.createElement('i')
                        deleteIcon.setAttribute('class', 'fas fa-trash')

                        let deleteBtn = document.createElement('button')
                        deleteBtn.setAttribute('type', 'button')
                        deleteBtn.setAttribute('onclick', `deleteParticular(${rowNumber})`)
                        deleteBtn.setAttribute('class', 'btn btn-sm btn-danger')
                        deleteBtn.setAttribute('title', 'Delete Particular')
                        deleteBtn.appendChild(deleteIcon)
                        
                        currentCell = newRow.insertCell(-1)
                        currentCell.setAttribute('class', 'text-center nowrap')
                        currentCell.appendChild(plusBtn)
                        currentCell.appendChild(minusBtn)
                        currentCell.appendChild(deleteBtn)

                        $('#add-particulars').modal('hide')

                        rowNumber++

                        const amountInputs = document.querySelectorAll('input[id*="amount_"]')

                        let totalAmount = 0

                        for (let index = 0; index < amountInputs.length; index++) {
                            totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
                        }

                        document.querySelector('#total').innerText = formatter.format(totalAmount)

                    })

                }
            })

        }

    }

    //adding quantity for items in new record billing
    function plusQuantity(index) {
        const QUANTITY = document.querySelector(`#qty_${index}`)
        QUANTITY.value = Number(QUANTITY.value) + 1

        const AMOUNT = document.querySelector(`#amount_${index}`)
        const AMOUNT_VALUE = AMOUNT.placeholder

        AMOUNT.value = formatter.format(Number(QUANTITY.value) * Number(AMOUNT_VALUE))

        const amountInputs = document.querySelectorAll('input[id*="amount_"]')

        let totalAmount = 0

        for (let index = 0; index < amountInputs.length; index++) {
            totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
        }

        document.querySelector('#total').innerText = formatter.format(totalAmount)
    }

    //subtracting quantity for items in new billing record
    function minusQuantity(index) {
        const QUANTITY = document.querySelector(`#qty_${index}`)
        if (QUANTITY.value > 1) {
            QUANTITY.value = Number(QUANTITY.value) - 1

            const AMOUNT = document.querySelector(`#amount_${index}`)
            const AMOUNT_VALUE = AMOUNT.placeholder

            AMOUNT.value = formatter.format(Number(QUANTITY.value) * Number(AMOUNT_VALUE))

            const amountInputs = document.querySelectorAll('input[id*="amount_"]')

            let totalAmount = 0

            for (let index = 0; index < amountInputs.length; index++) {
                totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
            }

            document.querySelector('#total').innerText = formatter.format(totalAmount)
        }
    }

    //deleting items in particular for new billing record
    function deleteParticular(index) {
        const row = document.querySelector(`#row_${index}`)
        row.parentNode.removeChild(row)

        const amountInputs = document.querySelectorAll('input[id*="amount_"]')

        let totalAmount = 0

        for (let index = 0; index < amountInputs.length; index++) {
            totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
        }

        document.querySelector('#total').innerText = formatter.format(totalAmount)
    }

    //when inputing directly on quantity input for new billing record
    function quantityInput(index) {
        const QUANTITY = document.querySelector(`#qty_${index}`)

        const inputValue = QUANTITY.value.replace(/\D/g, "")
        QUANTITY.value = inputValue

        if(QUANTITY.value > 0) {
            const AMOUNT = document.querySelector(`#amount_${index}`)
            const AMOUNT_VALUE = AMOUNT.placeholder

            AMOUNT.value = formatter.format(Number(QUANTITY.value) * Number(AMOUNT_VALUE))

            const amountInputs = document.querySelectorAll('input[id*="amount_"]')

            let totalAmount = 0

            for (let index = 0; index < amountInputs.length; index++) {
                totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
            }

            document.querySelector('#total').innerText = formatter.format(totalAmount)
        }
    }

    //adding new service in billing catalog for new billing record
    function addServices() {
        let flag = true
        
        const serviceName = document.querySelector('#service-name')
        const serviceDescription = document.querySelector('#service-description')
        const serviceAmount = document.querySelector('#service-amount')

        if(serviceName.value == '') {
            serviceName.classList.add('is-invalid')
            document.querySelector('#service-name-error').innerText = 'Service name field is required! Please enter service name.'
            document.querySelector('#service-name-error').style.display = 'block'
            flag = false
        } else {
            if(serviceName.classList.contains('is-invalid')) {
                serviceName.classList.remove('is-invalid')
            }
            document.querySelector('#service-name-error').innerText = ''
            document.querySelector('#service-name-error').style.display = 'none'
        }

        if(serviceAmount.value == '') {
            serviceAmount.classList.add('is-invalid')
            document.querySelector('#service-amount-error').innerText = 'Service amount field is required! Please enter service amount.'
            document.querySelector('#service-amount-error').style.display = 'block'
            flag = false
        } else {
            if(isNaN(serviceAmount.value)) {
                serviceAmount.classList.add('is-invalid')
                document.querySelector('#service-amount-error').innerText = 'Service amount field must be a valid number! Please enter service amount.'
                document.querySelector('#service-amount-error').style.display = 'block'
                flag = false
            } else {
                if(serviceAmount.classList.contains('is-invalid')) {
                    serviceAmount.classList.remove('is-invalid')
                }
                document.querySelector('#service-amount-error').innerText = ''
                document.querySelector('#service-amount-error').style.display = 'none'
            }
        }

        if(flag) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                data: {
                    'name': serviceName.value,
                    'description': serviceDescription.value,
                    'amount': serviceAmount.value
                },
                url: '/references/services/save',
                success: function() {
                    const serviceTable = document.querySelector('#service-table').getElementsByTagName('tbody')[0]

                    while (serviceTable.firstChild) {
                        serviceTable.removeChild(serviceTable.firstChild)
                    }

                    $.ajax({
                        url: '/get-services',
                        type: 'GET',
                        success: function(data) {
                            data.forEach(element => {
                                let rowNum = serviceTable.rows.length
                                let newRow = serviceTable.insertRow(rowNum)

                                let currentCell = newRow.insertCell(-1)
                                currentCell.innerText = element.name

                                currentCell = newRow.insertCell(-1)
                                currentCell.classList.add('text-right')
                                currentCell.innerText = formatter.format(element.amount);
                            });

                            Toast.fire({
                                icon: 'success',
                                text: 'New services record has been added!'
                            })
                        }
                    })

                    $('#add-services').modal('hide')
                    serviceName.value = ''
                    serviceDescription.value = ''
                    serviceAmount.value = ''
                }
            })
        }
    }

    //adding goods in billing catalog for new billing record
    function addGoods() {
        let flag = true

        const goodsName = document.querySelector('#goods-name')
        const goodsDescription = document.querySelector('#goods-description')
        const goodsAmount = document.querySelector('#goods-amount')

        if(goodsName.value == '') {
            goodsName.classList.add('is-invalid')
            document.querySelector('#goods-name-error').innerText = 'Goods name field is required! Please enter goods name.'
            document.querySelector('#goods-name-error').style.display = 'block'
            flag = false
        } else {
            if(goodsName.classList.contains('is-invalid')) {
                goodsName.classList.remove('is-invalid')
            }
            document.querySelector('#goods-name-error').innerText = ''
            document.querySelector('#goods-name-error').style.display = 'none'
        }

        if(goodsAmount.value == '') {
            goodsAmount.classList.add('is-invalid')
            document.querySelector('#goods-amount-error').innerText = 'Goods amount field is required! Please enter goods amount.'
            document.querySelector('#goods-amount-error').style.display = 'block'
            flag = false
        } else {
            if(isNaN(goodsAmount.value)) {
                goodsAmount.classList.add('is-invalid')
                document.querySelector('#goods-amount-error').innerText = 'Goods amount field must be a valid number! Please enter goods amount.'
                document.querySelector('#goods-amount-error').style.display = 'block'
                flag = false
            } else {
                if(goodsAmount.classList.contains('is-invalid')) {
                    goodsAmount.classList.remove('is-invalid')
                }
                document.querySelector('#goods-amount-error').innerText = ''
                document.querySelector('#goods-amount-error').style.display = 'none'
            }
        }

        if(flag) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                data: {
                    'name': goodsName.value,
                    'description': goodsDescription.value,
                    'amount': goodsAmount.value
                },
                url: '/references/goods/save',
                success: function() {
                    const goodsTable = document.querySelector('#goods-table').getElementsByTagName('tbody')[0]

                    while (goodsTable.firstChild) {
                        goodsTable.removeChild(goodsTable.firstChild)
                    }

                    $.ajax({
                        url: '/get-goods',
                        type: 'GET',
                        success: function(data) {
                            data.forEach(element => {
                                let rowNum = goodsTable.rows.length
                                let newRow = goodsTable.insertRow(rowNum)

                                let currentCell = newRow.insertCell(-1)
                                currentCell.innerText = element.name

                                currentCell = newRow.insertCell(-1)
                                currentCell.classList.add('text-right')
                                currentCell.innerText = formatter.format(element.amount);
                            });

                            Toast.fire({
                                icon: 'success',
                                text: 'New goods record has been added!'
                            })
                        }
                    })

                    $('#add-goods').modal('hide')
                    goodsName.value = ''
                    goodsDescription.value = ''
                    goodsAmount.value = ''
                }
            })

        }
    }

    //diagnosis modal for new billing record
    function openDiagnosisModal() {
        $('#add-diagnosis').modal('show')
        
        $('#diagnosis-select-container').select2({
            dropdownParent: $('#add-diagnosis'),
            placeholder: 'Select Diagnosis to Add',
            width: 'resolve'
        })
    }

    //adding diagnosis for new billing record
    function addDiagnosis() {
        const selectedInput = document.querySelector('#diagnosis')

        if(selectedInput.value == '') {
            document.querySelector('#diagnosis-error-select').innerText = 'Please select a diagnosis to add'
            document.querySelector('#diagnosis-error-select').style.display = 'block'
        } else {
            document.querySelector('#diagnosis-error-select').innerText = ''
            document.querySelector('#diagnosis-error-select').style.display = 'none'
           
            document.querySelector('#diagnosis-text').innerText += selectedInput.value + '\n'

            $('#add-diagnosis').modal('hide')

            $('#diagnosis-select-container').val(null).trigger('change');
        }
    }

    //remarks modal for new billing record
    function openRemarksModal() {
        $('#add-remarks').modal('show')
        
        $('#remarks-select-container').select2({
            dropdownParent: $('#add-remarks'),
            placeholder: 'Select Remarks to Add',
            width: 'resolve'
        })
    }

    //adding remarks for new billing record
    function addRemarks() {
        const selectedInput = document.querySelector('#remarks')

        if(selectedInput.value == '') {
            document.querySelector('#remarks-error-select').innerText = 'Please select a remarks to add'
            document.querySelector('#remarks-error-select').style.display = 'block'
        } else {
            document.querySelector('#remarks-error-select').innerText = ''
            document.querySelector('#remarks-error-select').style.display = 'none'
           
            document.querySelector('#remarks-text').innerText += selectedInput.value + '\n'

            $('#add-remarks').modal('hide')

            $('#remarks-select-container').val(null).trigger('change');
        }
    }

    //setting the values of hidden inputs before submitting the form for saving new billing record
    function setInputsBeforeSubmit() {
        const diagnosisInput = document.querySelector('#diagnosis-input')
        const remarksInput = document.querySelector('#remarks-input')
        const particularsInput = document.querySelector('#particulars-input')

        diagnosisInput.value = document.querySelector('#diagnosis-text').innerText
        remarksInput.value = document.querySelector('#remarks-text').innerText

        let particularsData = {
            items: [],
            descriptions: [],
            quantity: [],
            amount: []
        }

        const particularsTable = document.querySelector('#particulars-table').getElementsByTagName('tbody')[0]
        const ITEMS = document.querySelector('#particulars-table').querySelectorAll('td[id*="item_"]')
        const DESCRIPTION = document.querySelector('#particulars-table').querySelectorAll('td[id*="description_"]')
        const QUANTITY = document.querySelector('#particulars-table').querySelectorAll('input[id*="qty_"]')
        const AMOUNT = document.querySelector('#particulars-table').querySelectorAll('input[id*="amount_"]')

        if(particularsTable.rows.length > 0) {
            ITEMS.forEach((element, index) => {
                particularsData.items.push(element.innerText)
                particularsData.descriptions.push(DESCRIPTION[index].innerText)
                particularsData.quantity.push(QUANTITY[index].value)
                particularsData.amount.push(Number(AMOUNT[index].value.replace(/[^0-9.-]+/g, '')))
            })
            
            particularsInput.value = JSON.stringify(particularsData)

            $('#new-billing-form').submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please add particulars first!"
            })
        }
    }

    //open add particulars modal for editing billing record
    function editOpenParticularsModal(recordId) {
        $(`#add-particulars-${recordId}`).modal('show')

        const particularsServiceTable = document.querySelector(`#particulars-service-table-${recordId}`).getElementsByTagName('tbody')[0]
        const particularsGoodsTable = document.querySelector(`#particulars-goods-table-${recordId}`).getElementsByTagName('tbody')[0]

        while (particularsServiceTable.firstChild) {
            particularsServiceTable.removeChild(particularsServiceTable.firstChild)
        }

        while (particularsGoodsTable.firstChild) {
            particularsGoodsTable.removeChild(particularsGoodsTable.firstChild)
        }

        axios({
            method: 'get',
            url: '/get-services'
        }).then(function(response) {

            response.data.forEach(element => {
                let divElement = document.createElement('div')
                divElement.setAttribute('class', 'form-check')

                let checkInput = document.createElement('input')
                checkInput.type = 'checkbox'
                checkInput.id = `edit_${recordId}_service_${element.id}`
                checkInput.name = `edit_${recordId}_service_${element.id}`
                checkInput.classList.add('form-check-input')
                checkInput.value = element.id

                let nameLabel = document.createElement('label')
                nameLabel.setAttribute('class', 'form-check-label')
                nameLabel.setAttribute('for', checkInput.id)
                nameLabel.innerText = element.name

                let amountLabel = document.createElement('label')
                amountLabel.setAttribute('class', 'form-check-label')
                amountLabel.setAttribute('for', checkInput.id)
                amountLabel.innerText = formatter.format(element.amount)

                divElement.appendChild(checkInput)

                let rowNum = particularsServiceTable.rows.length
                let newRow = particularsServiceTable.insertRow(rowNum)

                let currentCell = newRow.insertCell(-1)
                currentCell.classList.add('text-center')
                currentCell.appendChild(divElement)

                currentCell = newRow.insertCell(-1)
                currentCell.appendChild(nameLabel)

                currentCell = newRow.insertCell(-1)
                currentCell.appendChild(amountLabel)
            })
        })

        axios({
            method: 'get',
            url: '/get-goods'
        }).then(function(response) {

            response.data.forEach(element => {
                let divElement = document.createElement('div')
                divElement.setAttribute('class', 'form-check')

                let checkInput = document.createElement('input')
                checkInput.type = 'checkbox'
                checkInput.id = `edit_${recordId}_goods_${element.id}`
                checkInput.name = `edit_${recordId}_goods_${element.id}`
                checkInput.classList.add('form-check-input')
                checkInput.value = element.id

                let nameLabel = document.createElement('label')
                nameLabel.setAttribute('class', 'form-check-label')
                nameLabel.setAttribute('for', checkInput.id)
                nameLabel.innerText = element.name

                let amountLabel = document.createElement('label')
                amountLabel.setAttribute('class', 'form-check-label')
                amountLabel.setAttribute('for', checkInput.id)
                amountLabel.innerText = formatter.format(element.amount)

                divElement.appendChild(checkInput)

                let rowNum = particularsGoodsTable.rows.length
                let newRow = particularsGoodsTable.insertRow(rowNum)

                let currentCell = newRow.insertCell(-1)
                currentCell.classList.add('text-center')
                currentCell.appendChild(divElement)

                currentCell = newRow.insertCell(-1)
                currentCell.appendChild(nameLabel)

                currentCell = newRow.insertCell(-1)
                currentCell.appendChild(amountLabel)
            })
        })
    }


    //adding particulars in editing billing record
    function editAddParticulars(recordId) {

        let particularsData = {
            services: [],
            goods: []
        }

        const editParticularsServiceTableCheckbox = document.querySelector(`#particulars-service-table-${recordId}`).getElementsByTagName('tbody')[0].querySelectorAll('input[type="checkbox"]')
        const editParticularsGoodsTableCheckbox = document.querySelector(`#particulars-goods-table-${recordId}`).getElementsByTagName('tbody')[0].querySelectorAll('input[type="checkbox"]')

        const editServiceTableCheckboxes = Array.from(editParticularsServiceTableCheckbox).some(x => x.checked)
        const editGoodsTableCheckboxes = Array.from(editParticularsGoodsTableCheckbox).some(x => x.checked)

        if(!editServiceTableCheckboxes && !editGoodsTableCheckboxes) {
            document.querySelector(`#particulars-feedback-${recordId}`).innerText = 'Please check atleast one checkbox from services or goods.'
            document.querySelector(`#particulars-feedback-${recordId}`).style.display = 'block'
        } else {
            document.querySelector(`#particulars-feedback-${recordId}`).innerText = ''
            document.querySelector(`#particulars-feedback-${recordId}`).style.display = 'none'

            editParticularsServiceTableCheckbox.forEach(element => {
                if(element.checked) {
                    particularsData.services.push(element.value)
                }
            })

            editParticularsGoodsTableCheckbox.forEach(element => {
                if(element.checked) {
                    particularsData.goods.push(element.value)
                }
            })

            axios({
                method: 'get',
                url: '/get-particulars',
                params: particularsData
            }).then(function(response) {

                response.data.forEach((element, index) => {
                    const editParticularsTable = document.querySelector(`#particulars-table-${recordId}`).getElementsByTagName('tbody')[0]
                    let rowNum = editParticularsTable.rows.length
                    let rowNumber = Number(editParticularsTable.lastElementChild.id.replace(`edit_${recordId}_row_`, ''))

                    let newRow = editParticularsTable.insertRow(rowNum)
                    newRow.id = `edit_${recordId}_row_${rowNumber + 1}`

                    let currentCell = newRow.insertCell(-1)
                    currentCell.id = `edit_${recordId}_item_${rowNumber + 1}`
                    currentCell.innerText = element.name

                    currentCell = newRow.insertCell(-1)
                    currentCell.id = `edit_${recordId}_description_${rowNumber + 1}`
                    currentCell.innerText = element.description

                    let qtyInput = document.createElement('input')
                    qtyInput.type = 'text'
                    qtyInput.id = `edit_${recordId}_qty_${rowNumber + 1}`
                    qtyInput.setAttribute('style', 'text-align: right;')
                    qtyInput.setAttribute('class', 'form-control form-control-sm')
                    qtyInput.setAttribute('oninput', `editQuantityInput(${recordId}, ${rowNumber + 1})`)
                    qtyInput.value = 1

                    currentCell = newRow.insertCell(-1)
                    currentCell.classList.add('col-1')
                    currentCell.appendChild(qtyInput)

                    let amountInput = document.createElement('input')
                    amountInput.type = 'text'
                    amountInput.id = `edit_${recordId}_amount_${rowNumber + 1}`
                    amountInput.setAttribute('style', 'text-align: right;')
                    amountInput.setAttribute('class', 'form-control form-control-sm col-12')
                    amountInput.setAttribute('readonly', '')
                    amountInput.placeholder = element.amount
                    amountInput.value = formatter.format(element.amount)

                    currentCell = newRow.insertCell(-1)
                    currentCell.classList.add('col-3')
                    currentCell.appendChild(amountInput)
                    
                    let minusIcon = document.createElement('i')
                    minusIcon.setAttribute('class', 'fas fa-minus')

                    let minusBtn = document.createElement('button')
                    minusBtn.setAttribute('type', 'button')
                    minusBtn.setAttribute('onclick', `editMinusQuantity(${recordId}, ${rowNumber + 1})`)
                    minusBtn.setAttribute('class', 'btn btn-sm btn-secondary mr-1')
                    minusBtn.setAttribute('title', 'Decrease Quantity')
                    minusBtn.appendChild(minusIcon)

                    let plusIcon = document.createElement('i')
                    plusIcon.setAttribute('class', 'fas fa-plus')

                    let plusBtn = document.createElement('button')
                    plusBtn.setAttribute('type', 'button')
                    plusBtn.setAttribute('onclick', `editPlusQuantity(${recordId}, ${rowNumber + 1})`)
                    plusBtn.setAttribute('class', 'btn btn-sm btn-secondary mr-1')
                    plusBtn.setAttribute('title', 'Increase Quantity')
                    plusBtn.appendChild(plusIcon)

                    let deleteIcon = document.createElement('i')
                    deleteIcon.setAttribute('class', 'fas fa-trash')

                    let deleteBtn = document.createElement('button')
                    deleteBtn.setAttribute('type', 'button')
                    deleteBtn.setAttribute('onclick', `editDeleteParticular(${recordId}, ${rowNumber + 1})`)
                    deleteBtn.setAttribute('class', 'btn btn-sm btn-danger')
                    deleteBtn.setAttribute('title', 'Delete Particular')
                    deleteBtn.appendChild(deleteIcon)
                    
                    currentCell = newRow.insertCell(-1)
                    currentCell.setAttribute('class', 'text-center nowrap')
                    currentCell.appendChild(plusBtn)
                    currentCell.appendChild(minusBtn)
                    currentCell.appendChild(deleteBtn)

                    $(`#add-particulars-${recordId}`).modal('hide')

                    const amountInputs = document.querySelectorAll(`input[id*="edit_${recordId}_amount_"]`)

                    let totalAmount = 0

                    for (let index = 0; index < amountInputs.length; index++) {
                        totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
                    }

                    document.querySelector(`#total-${recordId}`).innerText = formatter.format(totalAmount)

                })

            })
        }

    }

    //adding quantity for items in editing billing record
    function editPlusQuantity(recordId, index) {
        const QUANTITY = document.querySelector(`#edit_${recordId}_qty_${index}`)
        QUANTITY.value = Number(QUANTITY.value) + 1

        const AMOUNT = document.querySelector(`#edit_${recordId}_amount_${index}`)
        const AMOUNT_VALUE = AMOUNT.placeholder

        AMOUNT.value = formatter.format(Number(QUANTITY.value) * Number(AMOUNT_VALUE))

        const amountInputs = document.querySelectorAll(`input[id*="edit_${recordId}_amount_"]`)

        let totalAmount = 0

        for (let index = 0; index < amountInputs.length; index++) {
            totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
        }

        document.querySelector(`#total-${recordId}`).innerText = formatter.format(totalAmount)
    }

    //subtracting quantity for items in editing billing record
    function editMinusQuantity(recordId, index) {
        const QUANTITY = document.querySelector(`#edit_${recordId}_qty_${index}`)
        if (QUANTITY.value > 1) {
            QUANTITY.value = Number(QUANTITY.value) - 1

            const AMOUNT = document.querySelector(`#edit_${recordId}_amount_${index}`)
            const AMOUNT_VALUE = AMOUNT.placeholder

            AMOUNT.value = formatter.format(Number(QUANTITY.value) * Number(AMOUNT_VALUE))

            const amountInputs = document.querySelectorAll(`input[id*="edit_${recordId}_amount_"]`)

            let totalAmount = 0

            for (let index = 0; index < amountInputs.length; index++) {
                totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
            }

            document.querySelector(`#total-${recordId}`).innerText = formatter.format(totalAmount)
        }
    }

    //delete particular items in editing billing record
    function editDeleteParticular(recordId, index) {
        const row = document.querySelector(`#edit_${recordId}_row_${index}`)
        row.parentNode.removeChild(row)

        const amountInputs = document.querySelectorAll(`input[id*="edit_${recordId}_amount_"]`)

        let totalAmount = 0

        for (let index = 0; index < amountInputs.length; index++) {
            totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
        }

        document.querySelector(`#total-${recordId}`).innerText = formatter.format(totalAmount)
    }

    //when inputing directly on quantity input for editing billing record
    function editQuantityInput(recordId, index) {
        const QUANTITY = document.querySelector(`#edit_${recordId}_qty_${index}`)

        const inputValue = QUANTITY.value.replace(/\D/g, "")
        QUANTITY.value = inputValue

        if(QUANTITY.value > 0) {
            const AMOUNT = document.querySelector(`#edit_${recordId}_amount_${index}`)
            const AMOUNT_VALUE = AMOUNT.placeholder

            AMOUNT.value = formatter.format(Number(QUANTITY.value) * Number(AMOUNT_VALUE))

            const amountInputs = document.querySelectorAll(`input[id*="edit_${recordId}_amount_"]`)

            let totalAmount = 0

            for (let index = 0; index < amountInputs.length; index++) {
                totalAmount += Number(amountInputs[index].value.replace(/[^0-9.-]+/g, ''));
            }

            document.querySelector(`#total-${recordId}`).innerText = formatter.format(totalAmount)
        }
    }

    //add service in billing catalog for editing billing record
    function editAddService(recordId) {
        let flag = true
        
        const serviceName = document.querySelector(`#service-name-${recordId}`)
        const serviceDescription = document.querySelector(`#service-description-${recordId}`)
        const serviceAmount = document.querySelector(`#service-amount-${recordId}`)

        if(serviceName.value == '') {
            serviceName.classList.add('is-invalid')
            document.querySelector(`#service-name-error-${recordId}`).innerText = 'Service name field is required! Please enter service name.'
            document.querySelector(`#service-name-error-${recordId}`).style.display = 'block'
            flag = false
        } else {
            if(serviceName.classList.contains('is-invalid')) {
                serviceName.classList.remove('is-invalid')
            }
            document.querySelector(`#service-name-error-${recordId}`).innerText = ''
            document.querySelector(`#service-name-error-${recordId}`).style.display = 'none'
        }

        if(serviceAmount.value == '') {
            serviceAmount.classList.add('is-invalid')
            document.querySelector(`#service-amount-error-${recordId}`).innerText = 'Service amount field is required! Please enter service amount.'
            document.querySelector(`#service-amount-error-${recordId}`).style.display = 'block'
            flag = false
        } else {
            if(isNaN(serviceAmount.value)) {
                serviceAmount.classList.add('is-invalid')
                document.querySelector(`#service-amount-error-${recordId}`).innerText = 'Service amount field must be a valid number! Please enter service amount.'
                document.querySelector(`#service-amount-error-${recordId}`).style.display = 'block'
                flag = false
            } else {
                if(serviceAmount.classList.contains('is-invalid')) {
                    serviceAmount.classList.remove('is-invalid')
                }
                document.querySelector(`#service-amount-error-${recordId}`).innerText = ''
                document.querySelector(`#service-amount-error-${recordId}`).style.display = 'none'
            }
        }

        if(flag) {
            axios({
                method: 'post',
                url: '/references/services/save',
                data: {
                    name: serviceName.value,
                    description: serviceDescription.value,
                    amount: serviceAmount.value
                }
            }).then(function(response) {
                const serviceTable = document.querySelector(`#service-table-${recordId}`).getElementsByTagName('tbody')[0]

                while (serviceTable.firstChild) {
                    serviceTable.removeChild(serviceTable.firstChild)
                }

                axios({
                    method: 'get',
                    url: '/get-services',
                }).then(function(response) {
                    response.data.forEach(element => {
                        let rowNum = serviceTable.rows.length
                        let newRow = serviceTable.insertRow(rowNum)

                        let currentCell = newRow.insertCell(-1)
                        currentCell.innerText = element.name

                        currentCell = newRow.insertCell(-1)
                        currentCell.classList.add('text-right')
                        currentCell.innerText = formatter.format(element.amount)
                    })
                })

                serviceName.value = ''
                serviceDescription.value = ''
                serviceName.value = ''
                $(`#add-services-${recordId}`).modal('hide')
            })
        }
    }

    //add goods in billing catalog for editing billing record
    function editAddGoods(recordId) {
        let flag = true

        const goodsName = document.querySelector(`#goods-name-${recordId}`)
        const goodsDescription = document.querySelector(`#goods-description-${recordId}`)
        const goodsAmount = document.querySelector(`#goods-amount-${recordId}`)

        if(goodsName.value == '') {
            goodsName.classList.add('is-invalid')
            document.querySelector(`#goods-name-error-${recordId}`).innerText = 'Goods name field is required! Please enter goods name.'
            document.querySelector(`#goods-name-error-${recordId}`).style.display = 'block'
            flag = false
        } else {
            if(goodsName.classList.contains('is-invalid')) {
                goodsName.classList.remove('is-invalid')
            }
            document.querySelector(`#goods-name-error-${recordId}`).innerText = ''
            document.querySelector(`#goods-name-error-${recordId}`).style.display = 'none'
        }

        if(goodsAmount.value == '') {
            goodsAmount.classList.add('is-invalid')
            document.querySelector(`#goods-amount-error-${recordId}`).innerText = 'Goods amount field is required! Please enter goods amount.'
            document.querySelector(`#goods-amount-error-${recordId}`).style.display = 'block'
            flag = false
        } else {
            if(isNaN(goodsAmount.value)) {
                goodsAmount.classList.add('is-invalid')
                document.querySelector(`#goods-amount-error-${recordId}`).innerText = 'Goods amount field must be a valid number! Please enter goods amount.'
                document.querySelector(`#goods-amount-error-${recordId}`).style.display = 'block'
                flag = false
            } else {
                if(goodsAmount.classList.contains('is-invalid')) {
                    goodsAmount.classList.remove('is-invalid')
                }
                document.querySelector(`#goods-amount-error-${recordId}`).innerText = ''
                document.querySelector(`#goods-amount-error-${recordId}`).style.display = 'none'
            }
        }

        if(flag) {
            axios({
                method: 'post',
                url: '/references/goods/save',
                data: {
                    name: goodsName.value,
                    description: goodsDescription.value,
                    amount: goodsAmount.value
                }
            }).then(function(response) {
                const goodsTable = document.querySelector(`#goods-table-${recordId}`).getElementsByTagName('tbody')[0]

                while (goodsTable.firstChild) {
                    goodsTable.removeChild(goodsTable.firstChild)
                }

                axios({
                    method: 'get',
                    url: '/get-goods',
                }).then(function(response) {
                    response.data.forEach(element => {
                        let rowNum = goodsTable.rows.length
                        let newRow = goodsTable.insertRow(rowNum)

                        let currentCell = newRow.insertCell(-1)
                        currentCell.innerText = element.name

                        currentCell = newRow.insertCell(-1)
                        currentCell.classList.add('text-right')
                        currentCell.innerText = formatter.format(element.amount);
                    });
                })

                goodsName.value = ''
                goodsDescription.value = ''
                goodsAmount.value = ''
                $(`#add-goods-${recordId}`).modal('hide')

            })    
        }
    }

    //open add diagnosis modal for editing billing record
    function openEditDiagnosisModal(recordId) {
        $(`#add-diagnosis-${recordId}`).modal('show')

        $(`#diagnosis-select-container-${recordId}`).select2({
            dropdownParent: $(`#add-diagnosis-${recordId}`),
            placeholder: 'Select Remarks to Add',
            width: 'resolve'
        })
    }

    //open add remarks modal for editing billing record
    function openEditRemarksModal(recordId) {
        $(`#add-remarks-${recordId}`).modal('show')

        $(`#remarks-select-container-${recordId}`).select2({
            dropdownParent: $(`#add-remarks-${recordId}`),
            placeholder: 'Select Remarks to Add',
            width: 'resolve'
        })
    }

    //adding diagnosis for editing billing record
    function editAddDiagnosis(recordId) {
        const selectedInput = document.querySelector(`#diagnosis-${recordId}`)

        if(selectedInput.value == '') {
            document.querySelector(`#diagnosis-error-select-${recordId}`).innerText = 'Please select a diagnosis to add'
            document.querySelector(`#diagnosis-error-select-${recordId}`).style.display = 'block'
        } else {
            document.querySelector(`#diagnosis-error-select-${recordId}`).innerText = ''
            document.querySelector(`#diagnosis-error-select-${recordId}`).style.display = 'none'
        
            document.querySelector(`#diagnosis-text-${recordId}`).innerText += selectedInput.value + '\n'

            $(`#add-diagnosis-${recordId}`).modal('hide')

            // $(`diagnosis-${$record->id}`).val(null).trigger('change');
        }
    }

    //adding remarks for editing billing record
    function editAddRemarks(recordId) {
        const selectedInput = document.querySelector(`#remarks-${recordId}`)

        if(selectedInput.value == '') {
            document.querySelector(`#remarks-error-select-${recordId}`).innerText = 'Please select a remarks to add'
            document.querySelector(`#remarks-error-select-${recordId}`).style.display = 'block'
        } else {
            document.querySelector(`#remarks-error-select-${recordId}`).innerText = ''
            document.querySelector(`#remarks-error-select-${recordId}`).style.display = 'none'
        
            document.querySelector(`#remarks-text-${recordId}`).innerText += selectedInput.value + '\n'

            $(`#add-remarks-${recordId}`).modal('hide')

            $(`#remarks-${recordId}`).val(null).trigger('change');
        }
    }

    //setting the values of hidden inputs before submitting the form for updating the billing record
    function setUpdateInputsBeforeSubmit(recordId) {
        const diagnosisInput = document.querySelector(`#diagnosis-input-${recordId}`)
        const remarksInput = document.querySelector(`#remarks-input-${recordId}`)
        const particularsInput = document.querySelector(`#particulars-input-${recordId}`)

        diagnosisInput.value = document.querySelector(`#diagnosis-text-${recordId}`).innerText
        remarksInput.value = document.querySelector(`#remarks-text-${recordId}`).innerText

        let particularsData = {
            items: [],
            descriptions: [],
            quantity: [],
            amount: []
        }

        const particularsTable = document.querySelector(`#particulars-table-${recordId}`).getElementsByTagName('tbody')[0]
        const ITEMS = document.querySelector(`#particulars-table-${recordId}`).querySelectorAll(`td[id*="edit_${recordId}_item_"]`)
        const DESCRIPTION = document.querySelector(`#particulars-table-${recordId}`).querySelectorAll(`td[id*="edit_${recordId}_description_"]`)
        const QUANTITY = document.querySelector(`#particulars-table-${recordId}`).querySelectorAll(`input[id*="edit_${recordId}_qty_"]`)
        const AMOUNT = document.querySelector(`#particulars-table-${recordId}`).querySelectorAll(`input[id*="edit_${recordId}_amount_"]`)

        if(particularsTable.rows.length > 0) {
            ITEMS.forEach((element, index) => {
                particularsData.items.push(element.innerText)
                particularsData.descriptions.push(DESCRIPTION[index].innerText)
                particularsData.quantity.push(QUANTITY[index].value)
                particularsData.amount.push(Number(AMOUNT[index].value.replace(/[^0-9.-]+/g, '')))
            })
            
            particularsInput.value = JSON.stringify(particularsData)

            $(`#edit-billing-form-${recordId}`).submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please add particulars first!"
            })
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\PC\Desktop\project\alphamed-emr\resources\views/patients/billings/show.blade.php ENDPATH**/ ?>