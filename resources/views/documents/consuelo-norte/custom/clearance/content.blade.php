<div class="ap-clearance-content-content">

    <div class="ap-clearance-content-watermark">
        @if ($barangay->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
        @endif
    </div>

    <div class="ap-clearance-content-body">
        <h2 class="ap-text-title">
            BARANGAY CLEARANCE
        </h2>

        <h5 class="ap-text-salutation">
            TO WHOM MAY IT CONCERN:
        </h5>

        <p class="ap-text-content">
            This is to certify that the person whose name, picture, signature, thumb mark appear hereon has requested a Clearance from this office.
        </p>

        <div>
            <p>
                Name: <span class="ap-text-value">{{$constituent->fullName()}}</span>
            </p>
            <table width="100%" style="margin-top: -20px; margin-bottom: 0%;">
                <tbody>
                    <tr>
                        <td width="40%">
                            <p>
                                Gender: <span class="ap-text-value">{{$constituent->genders[$constituent->gender]}}</span>
                            </p>
                        </td>
                        <td width="60%"> 
                            <p>
                                Civil Status: <span class="ap-text-value">{{$constituent->civil_status ? $constituent->civilStatuses[$constituent->civil_status] : 'N/A'}}</span>
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
            <table width="100%" style="margin-top: -20px; margin-bottom: 0%;">
                <tbody>
                    <tr>
                        <td width="40%">
                            <p>
                                Date of birth: <span class="ap-text-value">{{strtoupper((new \Carbon\Carbon($constituent->date_of_birth))->format('M d, Y'))}}</span>
                            </p>
                        </td>
                        <td width="60%">
                            <p>
                                Place of birth: <span class="ap-text-value">{{$constituent->place_of_birth ?: 'NOT INDICATED'}}</span>
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p style="margin-top: 0px;">
                Address: <span class="ap-text-value">{{$constituent->address}}</span>
            </p>
            @php
                $purpose = '';
                $remarks = '';

                foreach($inputs as $input):
                    if($input->key == 'input_purpose'):
                        $purpose = $input->value;
                    endif;
                    if($input->key == 'input_remarks'):
                        $remarks = $input->value;
                    endif;
                endforeach;
            @endphp
            <p style="margin-top: 0px;">
                Purpose: <span class="ap-text-value">{{$purpose}}</span>
            </p>
        </div>
    </div>

    <div class="ap-clearance-content-details-photo">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(property_exists($options, 'with_applicant_photo') && $options->with_applicant_photo)

                    <div class="ap-clearance-content-photo">
                        @if($document->constituent_type_id == 2)
                            @if($constituent->photo)
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->photo}}">
                            @endif
                        @elseif($document->constituent_type_id == 3)
                            @if($constituent->owner_photo)
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->owner_photo}}">
                            @endif
                        @elseif($document->constituent_type_id == 4)
                            @if($constituent->owner_photo)
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->owner_photo}}">
                            @endif
                        @endif
                    </div>

                    @endif
                    
                    @if(property_exists($options, 'with_applicant_signature') && $options->with_applicant_signature)

                    <div class="ap-clearance-content-applicant-signature">
                        
                        <small>
                            APPLICANT SIGNATURE
                        </small>
                    </div>

                    @endif

                    
                </td>
                <td width="25%">
                    @if(property_exists($options, 'with_left_thumbmark') && $options->with_left_thumbmark)

                        @if($constituent->left_thumbmark)
                        <div class="ap-clearance-content-thumbmark-container">
                            <small>
                                LEFT THUMB
                            </small>
                            <div class="ap-clearance-content-photo">
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->left_thumbmark}}">
                            </div>
                        </div>
                        @else
                        <div class="ap-clearance-content-without-thumbmark-container">
                            <small>
                                LEFT THUMB
                            </small>
                            <div class="ap-clearance-content-thumbmark">
                                
                            </div>
                        </div>
                        @endif
                    
                    @endif
                </td>
                <td width="25%">
                    @if(property_exists($options, 'with_right_thumbmark') && $options->with_right_thumbmark)

                        @if($constituent->right_thumbmark)
                        <div class="ap-clearance-content-thumbmark-container">
                            <small>
                                RIGHT THUMB
                            </small>
                            <div class="ap-clearance-content-photo">
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->right_thumbmark}}">
                            </div>
                        </div>
                        @else
                        <div class="ap-clearance-content-without-thumbmark-container">
                            <small>
                                RIGHT THUMB
                            </small>
                            <div class="ap-clearance-content-thumbmark">
                                
                            </div>
                        </div>
                        @endif
                    
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-clearance-content-body"
        style="margin-top: 30px;">
        <p class="ap-text-content">
            {{$constituent->gender == 1 ? 'He':'She'}} is known to me to be a person of good moral character, a peace-loving and law-abiding citizen with good social standing in this community.
        </p>
        <p class="ap-text-content">
            This further certifies that the above mentioned person has no pending case as per record in the Barangay Case Blotter as of this date.
        </p>
        <p class="ap-text-content">
            Issued this {{(new \Carbon\Carbon($content->issuance_date))->format('jS')}} day of {{(new \Carbon\Carbon($content->issuance_date))->format('F')}}, {{(new \Carbon\Carbon($content->issuance_date))->format('Y')}} at Barangay Consuelo Norte, San Marcelino, Zambales.
        </p>
    </div>

    <div class="ap-clearance-content-details-signature">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(property_exists($options, 'with_left_approval') && $options->with_left_approval)
                    <div>
                        {{-- <small>
                            {{$approvals->left_approval->label}}
                        </small> --}}
                        
                        @if(property_exists($options, 'with_left_approval_signature') && $options->with_left_approval_signature && $document->left_signature)
                        <div class="ap-clearance-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->left_signature}}">
                            
                            <p>
                                {{$approvals->left_approval->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-clearance-content-approval-without-signature">
                            <p>
                                {{$approvals->left_approval->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(property_exists($options, 'with_left_approval_substitute') && $options->with_left_approval_substitute)
                    <div class="ap-clearance-mtop-10">
                        {{-- <small>
                            {{$approvals->left_approval_substitute->label}}
                        </small> --}}
                        
                        @if(property_exists($options, 'with_left_approval_substitute_signature') && $options->with_left_approval_substitute_signature && $document->left_signature_substitute)
                        <div class="ap-clearance-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->left_signature_substitute}}">
                            
                            <p>
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-clearance-content-approval-without-signature">
                            <p>
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
                <td width="50%">
                    @if(property_exists($options, 'with_right_approval') && $options->with_right_approval)
                    <div>
                        {{-- <small>
                            {{$approvals->right_approval->label}}
                        </small> --}}
    
                        @if(property_exists($options, 'with_right_approval_signature') && $options->with_right_approval_signature && $document->right_signature)
                        <div class="ap-clearance-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->right_signature }}">
                            <p>
                                {{$approvals->right_approval->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval->position}}
                            </small>
                            
                            <div style="margin-top: 15px;">
                                <small style="font-family: BrushScriptMTItalic;">
                                    Not valid without official seal
                                </small>
                            </div>
                            
                        </div>
                        @else
                        <div class="ap-clearance-content-approval-without-signature">
                            <p>
                                {{$approvals->right_approval->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval->position}}
                            </small>

                            <div style="margin-top: 15px;">
                                <small style="font-family: BrushScriptMTItalic; font-size: 18px;">
                                    Not valid without official seal
                                </small>
                            </div>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(property_exists($options, 'with_right_approval_substitute') && $options->with_right_approval_substitute)
                    <div class="ap-clearance-mtop-10">
                        {{-- <small>
                            {{$approvals->right_approval_substitute->label}}
                        </small> --}}
    
                        @if(property_exists($options, 'with_right_approval_substitute_signature') && $options->with_right_approval_substitute_signature && $document->right_signature)
                        <div class="ap-clearance-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->right_signature_substitute }}">
                            <p>
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval_substitute->position}}
                            </small>

                            <div style="margin-top: 15px;">
                                <small style="font-family: BrushScriptMTItalic;">
                                    Not valid without Official seal
                                </small>
                            </div>
                        </div>
                        @else
                        <div class="ap-clearance-content-approval-without-signature">
                            <p>
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval_substitute->position}}
                            </small>

                            <div style="margin-top: 15px;">
                                <small style="font-family: BrushScriptMTItalic; font-size: 18px;">
                                    Not valid without official seal
                                </small>
                            </div>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
            </tr>
        </table>
        
    </div>

</div>