<div id="tabulated-record-document-{{$record->id}}" style="display: none;">
    <div id="container" style="font-family: sans-serif; height: auto;">
        <div class="letter-heading">
            <div style="display: flex; justify-content: space-around; align-items: center;">
          <div class="modal-body">
               <div class="d-flex justify-content-around">
                    <div style="text-align: center;">
                    @if($owner->left_logo==null)
            
                    @else
              <img src="{{ asset('storage/' . $owner->left_logo) }}" width="100" height="100" style="border-radius: 50%;">
                    @endif
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                    <h2 style="font-weight: bold; margin: 0;">{{$owner->first_name }} {{$owner->middle_name}} {{$owner->last_name}}</h2>
                    <p style="font-size: 1.3rem; margin: 0;">{{$owner->specialty }}</p>
                    <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
                        @php
                        $data = $owner->clinic;
                        $itemCount = count($data);
                    @endphp
                    @foreach (range(0, $itemCount - 1) as $index)
                        <div>
                                <span> {{ $owner->clinic ? $owner->clinic[$index] : ''}} Room( {{$owner->clinic ? $owner->room_number[$index] : ''}} ) {{$owner->clinic ? $owner->schedule[$index] : ''}}
                                </span>
                        </div>
                        @endforeach
                 
                </div>
             
                </div>
                <div style="text-align: center;">
                   
                
                    @if($owner->right_logo==null)
                    <img src="{{ asset('images/AlphamedLogo.png') }}" width="100" height="100" style="border-radius: 50%;">
                    @else
                  
                    <img src="{{ asset('storage/' . $owner->right_logo) }}" width="100" height="100" style="border-radius: 50%;">
                   
                    @endif
                </div>
                </div>
                 <div class="row my-4 justify-content-center">
                    <h4 class="font-weight-bold"><u>TABULATION OF LABORATORY RECORD</u></h4>
                </div>
                <div class="col-8">
                <div  style="margin-left: 100px; font-size:22px" class="row font-weight-bold"><u>{{$patient->first_name }} {{$patient->middle_name }} {{$patient->last_name }}</u></div>
                </div>
                <br>
        <div class="row g-3 justify-content-center" style=" margin-left:30px;  width: 90%;text-align: center; ">
                        
                            <table class="excel-table" >
                                <thead>
                                    @php
                                        $generalList = json_decode($record->general_list, true) ?? [];
                                        $descriptionodosage = json_decode($record->general_dosage, true) ?? [];
                                        $descriptionolist = json_decode($record->general_chemistry, true) ?? [];
                                    @endphp
                                    <tr>
                                        <th style="">General Chemistry</th>
                                        <th style="  text-align:center "></th>
                                      
                                        
                                     
                                        @foreach ($descriptionolist as $key => $values)
                                        <th>
                                            @if($loop->first)
                                                <p>{{ \Carbon\Carbon::parse($record->entry_date)->format('F j, Y') }}</p>
                                            @else
                                                <p id="formatted_date" style="display: none;"></p>
                                            @endif
                                        </th>
                          
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $itemCount = count($descriptionodosage);
                                    @endphp
                                    @foreach (range(0, $itemCount - 1) as $index)
                                        @endforeach
                                        <tr>
                                            <td>@foreach (range(0, $itemCount - 1) as $index)
                                                <input type="text" 
                                                style="width:100%; text-align: center;" 
                                                {{-- name="microscopy[{{ $key }}][]"  
                                                id="microscopy_{{ $value }}"  --}}
                                                value="       {{ $generalList[$index] ?? '' }}" disabled>
                                               <br>
                                                    
                                                
                                                {{-- <li>{{ $descriptionodosage[$index] ?? '' }}</li> --}}
                                                @endforeach   </td>

                                            <td width="30%;">  @foreach (range(0, $itemCount - 1) as $index)
                                 
                                                <input type="text" 
                                                style="width:100%; text-align: center;" 
                                                {{-- name="microscopy[{{ $key }}][]"  
                                                id="microscopy_{{ $value }}"  --}}
                                                value="    {{ $descriptionodosage[$index] ?? '' }}" disabled>
                                               <br>
                                                @endforeach     </td>
                                           
                                          
                                            @foreach ($descriptionolist as $key => $values)
                                            <td >
                                             
                                                    @foreach ($values as $value)
                                                    <input type="text" 
                        style="width:100%; text-align: center;" 
                        name="general_chemistry[{{ $key }}][]"  
                        id="general_chemistry_{{ $value }}" 
                        value=" {{ $value }}">
                                                       
                                                        <br>
                                                    @endforeach
                                            
                                            </td>
                                                @endforeach
                                               
                                          
                                        </tr>
                                     
                                
                                </tbody>
                            </table>
            
                            
                        </div>
                
                        <div class="row g-3 justify-content-center" style=" margin-left:30px;  width: 90%;text-align: center; ">
                            <table class="excel-table1 " >
                                <thead>
                                   
                                    @php
                                    $generalList = json_decode($record->advanced_list, true) ?? [];
                                    $descriptionodosage = json_decode($record->advanced_dosage, true) ?? [];
                                    $descriptionolist = json_decode($record->advanced_chemistry, true) ?? [];
                                @endphp
                                <tr>
                                    <th style="border: none;">Advanced Chemistry</th>
                                    <th style=" background:none; border:none; width:10%; "> </th>
                                    
                                 
                                    @foreach ($descriptionolist as $key => $values)
                                    <th style=" background:none; border:none; width:10%; ">{{$key}} </th>
                                    @endforeach
                                </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $itemCount = count($descriptionodosage);
                                @endphp
                                @foreach (range(0, $itemCount - 1) as $index)
                                    @endforeach
                                    <tr>
                                        <td>@foreach (range(0, $itemCount - 1) as $index)
                                            <input type="text" 
                                            style="width:100%; text-align: center;" 
                                            name="microscopy[{{ $key }}][]"  
                                            id="microscopy_{{ $value }}" 
                                            value="       {{ $generalList[$index] ?? '' }}" disabled>
                                           <br>
                                                
                                            
                                            {{-- <li>{{ $descriptionodosage[$index] ?? '' }}</li> --}}
                                            @endforeach   </td>

                                        <td width="30%;">  @foreach (range(0, $itemCount - 1) as $index)
                             
                                            <input type="text" 
                                            style="width:100%; text-align: center;" 
                                            name="microscopy[{{ $key }}][]"  
                                            id="microscopy_{{ $value }}" 
                                            value="    {{ $descriptionodosage[$index] ?? '' }}" disabled>
                                           <br>
                                            @endforeach     </td>
                                        @foreach ($descriptionolist as $key => $values)
                                        <td>
                                         
                                                @foreach ($values as $value)
                                                <input type="text" 
                    style="width:100%; text-align: center;" 
                    name="advanced_chemistry[{{ $key }}][]"  
                    id="advanced_chemistry_{{ $value }}" 
                    value=" {{ $value }}">
                                                   
                                                    <br>
                                                @endforeach
                                        
                                        </td>
                                            @endforeach
                                           
                                    </tr>
                             
                                </tbody>
                            </table>
                            
                  
                   
                        </div>
                        <div class="row g-3 justify-content-center" style=" margin-left:30px;  width: 90%;text-align: center; ">
                            <table class="excel-table2"  >
                                <thead>
                                   
                                    @php
                                    $generalList = json_decode($record->hematology_list, true) ?? [];
                                    $descriptionodosage = json_decode($record->hematology_dosage, true) ?? [];
                                    $descriptionolist = json_decode($record->hematology, true) ?? [];
                                @endphp
                                <tr>
                                    <th style="border: none;">Hematology</th>
                                    <th style=" background:none; border:none; width:10%; "> </th>
                                    
                                 
                                    @foreach ($descriptionolist as $key => $values)
                                    <th style=" background:none; border:none; width:10%; ">{{$key}} </th>
                                    @endforeach
                                </tr>
                                </thead>
                            <tbody>
                              
                                @php
                                $itemCount = count($descriptionodosage);
                            @endphp
                            @foreach (range(0, $itemCount - 1) as $index)
                                @endforeach
                                <tr>
                                    <td>@foreach (range(0, $itemCount - 1) as $index)
                                        <input type="text" 
                                        style="width:100%; text-align: center;" 
                                        name="microscopy[{{ $key }}][]"  
                                        id="microscopy_{{ $value }}" 
                                        value="       {{ $generalList[$index] ?? '' }}" disabled>
                                     
                                       <br>
                                            
                                        
                                        {{-- <li>{{ $descriptionodosage[$index] ?? '' }}</li> --}}
                                        @endforeach   </td>

                                    <td width="30%;">  @foreach (range(0, $itemCount - 1) as $index)
                         
                                      
                                       <input type="text" 
                                       style="width:100%; text-align: center;" 
                                       name="microscopy[{{ $key }}][]"  
                                       id="microscopy_{{ $value }}" 
                                       value="    {{ $descriptionodosage[$index] ?? '' }}" disabled>
                                       <br>
                                        @endforeach     </td>
                                    @foreach ($descriptionolist as $key => $values)
                                    <td>
                                     
                                            @foreach ($values as $value)
                                            <input type="text" 
                style="width:100%; text-align: center;" 
                name="hematology[{{ $key }}][]"  
                id="hematology_{{ $value }}" 
                value=" {{ $value }}">
                                               
                                                <br>
                                            @endforeach
                                    
                                    </td>
                                        @endforeach
                                       
                                </tr>
                            </tbody>
                        </table>
                
                
                
                        </div>
                        <div class="row g-3 justify-content-center" style=" margin-left:30px;  width: 90%;text-align: center; ">
                         
                            <table class="excel-table3"   >
                                <thead>
                                   
                                    @php
                                    $generalList = json_decode($record->microscopy_list, true) ?? [];
                                    $descriptionodosage = json_decode($record->microscopy_dosage, true) ?? [];
                                    $descriptionolist = json_decode($record->microscopy, true) ?? [];
                                @endphp
                                <tr>
                                    <th style="border: none;">Microscopy</th>
                                    <th style=" background:none; border:none; width:10%; "> </th>
                                    
                                 
                                    @foreach ($descriptionolist as $key => $values)
                                    <th style=" background:none; border:none; width:10%; "> {{$key}}</th>
                                    @endforeach
                                </tr>
                                </thead>
                              
                            <tbody>
                                @php
                                $itemCount = count( $generalList);
                            @endphp
                            @foreach (range(0, $itemCount - 1) as $index)
                                @endforeach
                                <tr>
                                    <td>@foreach (range(0, $itemCount - 1) as $index)
                                        <input type="text" 
                                        style="width:100%; text-align: center;" 
                                        name="microscopy[{{ $key }}][]"  
                                        id="microscopy_{{ $value }}" 
                                        value="   {{ $generalList[$index] ?? '' }}" disabled>
                                     
                                       <br>
                                            
                                        
                                        {{-- <li>{{ $descriptionodosage[$index] ?? '' }}</li> --}}
                                        @endforeach   </td>

                                    <td>  @foreach (range(0, $itemCount - 1) as $index)
                                        <input type="text" 
                                        style="width:100%; text-align: center;" 
                                        name="microscopy[{{ $key }}][]"  
                                        id="microscopy_{{ $value }}" 
                                        value="       {{ $descriptionodosage[$index] ?? '' }}" disabled>
                                      
                                       <br>
                                        @endforeach     </td>
                                    @foreach ($descriptionolist as $key => $values)
                                    <td>
                                     
                                            @foreach ($values as $value)
                                            <input type="text" 
                style="width:100%; text-align: center;" 
                name="microscopy[{{ $key }}][]"  
                id="microscopy_{{ $value }}" 
                value=" {{ $value }}">
                                               
                                                <br>
                                            @endforeach
                                    
                                    </td>
                                        @endforeach
                                       
                                </tr>
                            </tbody>
                        </table>
                        <div style="margin-right: 0px; margin-top: 5px; text-align: right;"><span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->fullname }}.{{$owner->title }}</span> </div>
                        <div style="margin-right: 50px; margin-top: 5px; text-align:  right;">License #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->prc_license }}</span></div>
                        <div style="margin-right: 55px; margin-top: 5px; text-align:  right;">PTR #:<span style="border-bottom: 1px solid black; padding: 0 10px;">{{$owner->ptr_license }}</span></div>


            </div>

        </div>
        </div>
    </div>
</div>
