<div id="tabulated-record-document-<?php echo e($record->id); ?>" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: auto;">
        <div class="letter-heading">
              <div style="display: flex; justify-content: space-around; align-items: center;">
                <div style="text-align: center;">
                    <?php if($owner->left_logo==null): ?>
             <img src="<?php echo e(asset('images/white.jpg')); ?>" width="100" height="100" style="border-radius: 70%;">
                    <?php else: ?>
              <img src="<?php echo e(asset('storage/' . $owner->left_logo)); ?>" width="100" height="100" style="border-radius: 50%;">
                    <?php endif; ?>
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                    <h2 style="font-weight: bold; margin: 0;"><?php echo e($owner->first_name); ?> <?php echo e($owner->middle_name); ?> <?php echo e($owner->last_name); ?></h2>
                    <p style="font-size: 1.3rem; margin: 0;"><?php echo e($owner->specialty); ?></p>
                    <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
                        <?php
                        $data = $owner->clinic;
                        $itemCount = count($data);
                    ?>
                    <?php $__currentLoopData = range(0, $itemCount - 1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div>
                                <span> <?php echo e($owner->clinic ? $owner->clinic[$index] : ''); ?> Room( <?php echo e($owner->clinic ? $owner->room_number[$index] : ''); ?> ) <?php echo e($owner->clinic ? $owner->schedule[$index] : ''); ?>

                                </span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 
                </div>
             
                </div>
                <div style="text-align: center;">
                   
                
                    <?php if($owner->right_logo==null): ?>
                    <img src="<?php echo e(asset('images/AlphamedLogo.png')); ?>" width="100" height="100" style="border-radius: 50%;">
                    <?php else: ?>
                  
                    <img src="<?php echo e(asset('storage/' . $owner->right_logo)); ?>" width="100" height="100" style="border-radius: 50%;">
                   
                    <?php endif; ?>
                </div>
            </div>
    
            </div>
        </div>
        <div style="text-align: center;">
            <h3><u>TABULATION OF LABORATORY RECORD</u></h3>
        </div>
                     <div class="col-8">
    <div class="row font-weight-bold" style="margin-left: 100px; font-size: 15px;">
        <u><?php echo e($patient->first_name); ?> <?php echo e($patient->middle_name); ?> <?php echo e($patient->last_name); ?></u>
        <u style="margin-left: 350px; font-size: 15px; text-align: right;"><?php echo e(\Carbon\Carbon::parse($record->entry_date)->format('F j, Y')); ?></u>
    </div>

    </div>
    
    <br>
    <br>
        <div class="letter-body" style="margin-top: 50px;">
           
         
            <br>
          

            
            <form id="edit-tabulated-record-form-<?php echo e($record->id); ?>" method="POST" action="<?php echo e(route('tabulated_record.update', $record)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="row g-3 justify-content-center" style="margin-top:-90px;">
                   
                    <div class="col">
                        <div class="col-sm-6 input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            </div>
                            
                           

            
                        </div>
                    </div>
                </div>
            
                <br>

                <div class="row g-3 ">
   
                   
                    <div class="row g-3 justify-content-center" style="text-align: center; margin-left:30px;">
                     
                        <table style="width: 100%; font-size: 1rem; margin: 10px 0; border-collapse: collapse;">
                            <thead>
                                
                                <?php
                                    $List = $record->list = is_string($record->list) ? json_decode($record->list, true) : $record->list;
                                    $dosage = $record->dosage = is_string($record->dosage) ? json_decode($record->dosage, true) : $record->dosage;
                                    $result = $record->result_of_tabulated = is_string($record->result_of_tabulated) ? json_decode($record->result_of_tabulated, true) : $record->result_of_tabulated;
                                ?>
                                  <tr>
                                    <th style="border: none;">Tests</th>
                                    <th style="border: none;">Normal Values</th>
                                    <?php
                                        // Decode the JSON string to an array for the dates
                                        $dates = json_decode($record->date_of_tabulated, true); // true returns an associative array
                                    ?>
                        
                                    <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <th style="border: none;" id="dates"><?php echo e($date); ?></th>
                                        <input type="hidden" required="" class="form-control" value="<?php echo e($date); ?>" id="header-date-input-0" name="date_of_tabulated[]">
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



                                </tr>
                            </thead>
                            <tbody class="tbody-white" id="tbody-white">
                                <?php
                                // Check if $record->list is a string
                                if (is_string($record->list)) {
                                    // If it's a JSON string, try to decode it
                                    $record->list = json_decode($record->list, true);
                                    // If JSON decoding fails, treat it as a comma-separated string
                                    if (json_last_error() !== JSON_ERROR_NONE) {
                                        $record->list = explode(', ', $record->list);
                                    }
                                }
                            
                                // Ensure $record->list is an array
                                $itemCount = is_array($record->list) ? count($record->list) : 0;

                            ?>
                            
                        
                            <tr id="edited_row">
                                <td>
                                    <?php $__currentLoopData = range(1, $itemCount); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <input type="text" 
                                           style="width:100%; text-align: center;" 
                                           name="list[<?php echo e($index); ?>]"  
                                           id="list_<?php echo e($index); ?>" 
                                           value="<?php echo e($record->list[$index-1] ?? ''); ?>" 
                                           disabled>
                                           <br>
                                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>

                                <?php
                                if (is_string($record->dosage)) {
                                    // If it's a JSON string, try to decode it
                                    $record->dosage = json_decode($record->dosage, true);
                                    // If JSON decoding fails, treat it as a comma-separated string
                                    if (json_last_error() !== JSON_ERROR_NONE) {
                                        $record->dosage = explode(', ', $record->dosage);
                                    }
                                }

                            
                                // Ensure $record->list is an array
                                $itemCount1 = is_array($record->list) ? count($record->list) : 0;
                                
                               ?>
                                <td>
                                    <?php $__currentLoopData = range(1, $itemCount1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <input type="text" 
                                           style="width:100%; text-align: center;" 
                                           name="dosage[<?php echo e($index); ?>]"  
                                           id="dosage_<?php echo e($index); ?>" 
                                           value="<?php echo e($record->dosage[$index-1]  ?? ''); ?>" 
                                           disabled>
                                           <br>
                                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>

                                <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $values): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td >
                                 
                                        <?php $__currentLoopData = $values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <input type="text" 
            style="width:100%; text-align: center;" 
            name="result_of_tabulated[<?php echo e($key); ?>][]"  
            id="result_of_tabulated[<?php echo e($value); ?>]" 
            value=" <?php echo e($value); ?>">
                                            
                                            <br>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            </tr>
               
                            </tbody>
                        </table>
            
            
                    </div>
            
                  
                  
                    <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->fullname); ?>.<?php echo e($owner->title); ?></span> </div>
                    <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->prc_license); ?></span></div>
                    <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;"><?php echo e($owner->ptr_license); ?></span></div>
                  
            
                        
                 
            
                    </div>
            
                   
                </div>
                
                
            
                
                <input type="hidden" name="patient"  id="patient" value="<?php echo e($patient->id); ?>">
            </form>

        </div>
        </div>
    </div>
</div>
<style>
    .hidden {
          display: none;
      }
      .buttongreen {
          background-color: #28a745;
          color: white;
          border: none;
          padding: 0.5rem 1rem;
          font-size: 0.875rem;
          cursor: pointer;
          border-radius: 3%
          
      }
      .buttongreen:hover {
          background-color: #218838;
      }
  .rotate {
  display: inline-block; /* Ensures the element is treated as a block for transformation */
  transform: rotate(-60deg); /* Rotates the element by 100 degrees */
  /* Optional: adjust positioning and alignment */
  margin: 20px; /* Adds space around the label */
}
input[type="text"] {
  border: none; /* Removes the border */
  background: none; /* Removes the background */
  outline: none; /* Removes the default focus outline, optional */
  padding: 0; /* Optional: removes any padding if present */
  margin: 0; /* Optional: removes any margin if present */
 
}

</style><?php /**PATH C:\Users\PC\Desktop\project\bital_emr\resources\views/patients/tabulated-record/document-template.blade.php ENDPATH**/ ?>