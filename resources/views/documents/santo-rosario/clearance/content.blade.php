<div class="ap-content-content">

    <div class="ap-content-body">
        @php

            if(count($inputs)):

                $inputPurpose = '';
                $inputRemarks = '';

                foreach($inputs as $input):

                if ($input->key == 'input_purpose'):
                    $inputPurpose = $input->value;
                endif;

                if ($input->key == 'input_remarks'):
                    $inputRemarks = $input->value;
                endif;

                endforeach;
                
            endif;

        @endphp

        <h1 style="text-align: center; font-family: BebasNeueRegular;">
            BARANGAY CLEARANCE
        </h1>

        <table width="100%">
            <tr>
                <td width="70%">

                    <h5 style="font-weight: bold;">
                        TO WHOM MAY IT MAY CONCERN:
                    </h5>

                    <p>
                        This is to certify that the person whose name, picture, thumb mark and signature print appear hereon is a bonafide resident of this barangay.
                    </p>

                    <table width="100%" style="margin-top: 10px;">
                        <tr>
                            <td width="30%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px;">
                                    Name:
                                </p>
                            </td>
                            <td width="70%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px; font-weight: bold;">
                                    {{$constituent->fullName()}}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td width="30%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px;">
                                    Address:
                                </p>
                            </td>
                            <td width="70%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px; font-weight: bold;">
                                    {{$constituent->address}}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td width="30%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px; text">
                                    Birthdate:
                                </p>
                            </td>
                            <td width="70%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px; font-weight: bold;">
                                    {{strtoupper((new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y'))}}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td width="30%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px;">
                                    Purpose:
                                </p>
                            </td>
                            <td width="70%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px; font-weight: bold;">
                                    {{strtoupper($inputPurpose)}}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td width="30%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px;">
                                    Remarks
                                </p>
                            </td>
                            <td width="70%">
                                <p style="margin-top: 2px !important; margin-bottom: 2px !important; text-indent: 0px; font-weight: bold; color: red;">
                                    {{strtoupper($inputRemarks)}}
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
                <td width="30%">
                    <div class="ap-content-details-photo">
                        @if(property_exists($options, 'with_applicant_photo') && $options->with_applicant_photo)

                        <div class="ap-content-photo">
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

                        @if(property_exists($options, 'with_right_thumbmark') && $options->with_right_thumbmark)

                            @if($constituent->right_thumbmark)
                            <div class="ap-content-thumbmark-container">
                                
                                <div class="ap-content-photo">
                                    <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->right_thumbmark}}">
                                </div>
                                <small>
                                    THUMBMARK
                                </small>
                            </div>
                            @else
                            <div class="ap-content-without-thumbmark-container">
                                
                                <div class="ap-content-thumbmark">
                                    
                                </div>
                                <small>
                                    THUMBMARK
                                </small>
                            </div>
                            @endif
                        
                        @endif

                        @if(property_exists($options, 'with_applicant_signature') && $options->with_applicant_signature)

                        <div class="ap-content-applicant-signature">
                            
                            <small>
                                APPLICANT SIGNATURE
                            </small>
                        </div>

                        @endif
                    </div>
                    
                </td>
            </tr>
        </table>
        
    </div> 

    <div class="ap-content-document" style="margin-top: 30px;">

        <table class="ap-content-table" width="100%">
            <tr>
                <td width="49%">
                    
                
                    @if(property_exists($options, 'with_qr_code') && $options->with_qr_code)
                    <div class="ap-seal">
                        <small>
                            SCAN TO VERIFY
                        </small>
                    </div>

                    <div class="ap-mtop-5">
                        @php
                            $url = env('BARANGAY_ONLINE_URL') . '/documents/' . $document->slug->code;
                            $base64encode = base64_encode(\QrCode::format('png')
                                                            // ->merge(asset('image/logo/vh-favicon.jpg'), 0.2, true)
                                                            ->size(100)
                                                            ->errorCorrection('H')
                                                            ->generate($url));
                        @endphp
                        <img src="data:image/png;base64, {!! $base64encode !!} " width="100" height="100" style="display: block; margin-left: auto; margin-right: auto;">
                    </div>
                    @endif
                        
                </td>
                <td width="2%"></td>
                <td width="49%">
                    <table width="100%">
                        @if(property_exists($options, 'with_issuance_date') && $options->with_issuance_date)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    DATE ISSUED:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'issuance_date') && $content->issuance_date)
                                        <small>
                                            {{strtoupper( (new \Carbon\Carbon($content->issuance_date))->format('F d, Y') )}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
            
                        @if(property_exists($options, 'with_expiration_date') && $options->with_expiration_date)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    VALID UNTIL:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'expiration_date') && $content->expiration_date)
                                        <small>
                                            {{strtoupper( (new \Carbon\Carbon($content->expiration_date))->format('F d, Y') )}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
                    @if(property_exists($options, 'with_barangay_id') && $options->with_barangay_id)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    BARANGAY ID:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'barangay_id') && $content->barangay_id)
                                        <small>
                                            {{$content->barangay_id}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
        
                        @if(property_exists($options, 'with_or_no') && $options->with_or_no)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    O.R. NO:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'or_no') && $content->or_no)
                                        <small>
                                            {{$content->or_no}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
            
                        @if(property_exists($options, 'with_or_amount') && $options->with_or_amount)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    O.R. AMOUNT:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'or_amount') && $content->or_amount)
                                        <small>
                                            P {{ number_format($content->or_amount, 2) }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
                        
                        @if($document->constituent_type_id == 2)
                            @if(property_exists($options, 'with_res_cert_no') && $options->with_res_cert_no)
                            <tr>
                                <td width="40%">
                                    <small class="ap-label">
                                        RESIDENT NO:
                                    </small>
                                </td>
                                <td width="60%">
                                    <div class="ap-text">
                                        @if(property_exists($content, 'res_cert_no') && $content->res_cert_no)
                                            <small>
                                                {{$content->res_cert_no}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                        @endif
        
                        @if(property_exists($options, 'with_control_no') && $options->with_control_no)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    DOCUMENT NO:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    <small>
                                        {{$document->code}}
                                    </small>
                                </div>
                            </td>
                        </tr>
                        @endif
                        @if(property_exists($options, 'with_ctc_no') && $options->with_ctc_no)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    CTC NO:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'ctc_no') && $content->ctc_no)
                                        <small>
                                            {{$content->ctc_no}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
                        @if(property_exists($options, 'with_ctc_date') && $options->with_ctc_date)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    CTC DATE:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'ctc_date') && $content->ctc_date)
                                        <small>
                                            {{strtoupper( (new \Carbon\Carbon($content->ctc_date))->format('F d, Y') )}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
        
                        @if(property_exists($options, 'with_ctc_place') && $options->with_ctc_place)
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    CTC PLACE:
                                </small>
                            </td>
                            <td width="60%">
                                <div class="ap-text">
                                    @if(property_exists($content, 'ctc_place') && $content->ctc_place)
                                        <small>
                                            {{strtoupper( $content->ctc_place )}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-content-details-signature" style="margin-top: 40px;">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(property_exists($options, 'with_left_approval') && $options->with_left_approval)
                    <div>
                        <small>
                            {{$approvals->left_approval->label}}
                        </small>
                        
                        @if(property_exists($options, 'with_left_approval_signature') && $options->with_left_approval_signature && $document->left_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->left_signature}}">
                            
                            <p style="font-size: 14px !important;">
                                {{$approvals->left_approval->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p style="font-size: 14px !important;">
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
                    <div class="ap-mtop-10">
                        <small>
                            {{$approvals->left_approval_substitute->label}}
                        </small>
                        
                        @if(property_exists($options, 'with_left_approval_substitute_signature') && $options->with_left_approval_substitute_signature && $document->left_signature_substitute)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->left_signature_substitute}}">
                            
                            <p style="font-size: 14px !important;">
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p style="font-size: 14px !important;">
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
                        <small>
                            {{$approvals->right_approval->label}}
                        </small>
    
                        @if(property_exists($options, 'with_right_approval_signature') && $options->with_right_approval_signature && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->right_signature }}">
                            <p style="font-size: 14px !important;">
                                {{$approvals->right_approval->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p style="font-size: 14px !important;">
                                {{$approvals->right_approval->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(property_exists($options, 'with_right_approval_substitute') && $options->with_right_approval_substitute)
                    <div class="ap-mtop-10">
                        <small>
                            {{$approvals->right_approval_substitute->label}}
                        </small>
    
                        @if(property_exists($options, 'with_right_approval_substitute_signature') && $options->with_right_approval_substitute_signature && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->right_signature_substitute }}">
                            <p style="font-size: 14px !important;">
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p style="font-size: 14px !important;">
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval_substitute->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>
</div>

<div style="position: fixed; top: 1250px; bottom: 0; right: 22px; width: 700px;">
    <img src="{{ asset('assets/images/santo-rosario/footer-6.png') }}" style="width: 100%;" alt="Tagline">
</div>