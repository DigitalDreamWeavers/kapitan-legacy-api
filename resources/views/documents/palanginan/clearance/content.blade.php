<div class="ap-content-content">

    <div class="ap-content-watermark">
        @if ($barangay->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
        @endif
    </div>

    {{-- <p class="ap-content-title">
        @if(property_exists($content, 'title') && $content->title)
            {{strtoupper($content->title)}}
        @endif
    </p>

    <p class="ap-content-salutation">
        @if(property_exists($content, 'salutation') && $content->salutation)
            {{$content->salutation}}
        @endif
    </p> --}}

    <div class="ap-content-body">
        @php

            $modifiedContentBody = str_replace(
                '{{content_title}}',
                $content->title,
                $content->body
            );

            $modifiedContentBody = str_replace(
                '{{content_salutation}}',
                $content->salutation,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_checked}}',
                '<span class="bx bx-checkbox-checked" style="font-size: 60px; line-height: 38px; vertical-align: middle;"></span>',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_unchecked}}',
                '<span class="bx bx-checkbox" style="font-size: 60px; line-height: 38px; vertical-align: middle;"></span>',
                $modifiedContentBody
            );

            if($template->constituent_type_id == 2):

                $modifiedContentBody = str_replace(
                    '{{resident_full_name}}',
                    $constituent->fullName(),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_age}}',
                    (new \Carbon\Carbon($constituent->date_of_birth))->age,
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_date_of_birth}}',
                    strtoupper((new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y')),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_place_of_birth}}',
                    strtoupper($constituent->place_of_birth),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_address}}',
                    strtoupper($constituent->address),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender}}',
                    strtoupper($constituent->gender == 1 ? 'MALE':'FEMALE'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_civil_status}}',
                    $constituent->civil_status
                        ? strtoupper($constituent->civilStatuses[$constituent->civil_status])
                        : '',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_pronoun_title_case}}',
                    $constituent->gender == 1 ? 'He':'She',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_pronoun_lower_case}}',
                    $constituent->gender == 1 ? 'he':'she',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_title_case}}',
                    $constituent->gender == 1 ? 'His':'Her',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_lower_case}}',
                    $constituent->gender == 1 ? 'his':'her',
                    $modifiedContentBody
                );

            elseif($template->constituent_type_id == 3):

                $modifiedContentBody = str_replace(
                    '{{establishment_name}}',
                    strtoupper($constituent->name),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_type}}',
                    strtoupper($constituent->type),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_address}}',
                    strtoupper($constituent->address),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_name}}',
                    strtoupper($constituent->owner_name),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_contact_no}}',
                    strtoupper($constituent->owner_contact_no),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_address}}',
                    strtoupper($constituent->owner_address),
                    $modifiedContentBody
                );

            elseif($template->constituent_type_id == 4):

                $modifiedContentBody = str_replace(
                    '{{lot_building_address}}',
                    strtoupper($constituent->address),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_north}}',
                    strtoupper($constituent->north),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_south}}',
                    strtoupper($constituent->south),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_east}}',
                    strtoupper($constituent->east),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_west}}',
                    strtoupper($constituent->west),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_size}}',
                    strtoupper($constituent->size),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_name}}',
                    strtoupper($constituent->owner_name),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_contact_no}}',
                    strtoupper($constituent->owner_contact_no),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_address}}',
                    strtoupper($constituent->owner_address),
                    $modifiedContentBody
                );

            endif;

            if(count($inputs)):
                foreach($inputs as $input):

                $modifiedContentBody = str_replace(
                    '{{' . $input->key . '}}',
                    $input->value,
                    $modifiedContentBody
                );

                endforeach;
                
            endif;

            if(count($tables)):

                foreach($tables as $table):

                    $modifiedContentBody = str_replace(
                        '{{' . $table->key . '}}',
                        formDocumentTable($table),
                        $modifiedContentBody
                    );

                endforeach;

            endif;

        @endphp
        
        {!! $modifiedContentBody !!}
    </div>

    <div class="ap-content-details-photo">
        <table width="100%">
            <tr>
                <td width="40%">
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
                    
                    @if(property_exists($options, 'with_applicant_signature') && $options->with_applicant_signature)

                    <div class="ap-content-applicant-signature">
                        
                        <small>
                            APPLICANT SIGNATURE
                        </small>
                    </div>

                    @endif

                    
                </td>

                <td width="30%">
                    <table width="100%">
                        <tr>
                            <td width="30%">
                                @if(property_exists($options, 'with_left_thumbmark') && $options->with_left_thumbmark)
            
                                    @if($constituent->left_thumbmark)
                                    <div class="ap-content-thumbmark-container">
                                        <small>
                                            LEFT THUMB
                                        </small>
                                        <div class="ap-content-photo">
                                            <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->left_thumbmark}}">
                                        </div>
                                    </div>
                                    @else
                                    <div class="ap-content-without-thumbmark-container">
                                        <small>
                                            LEFT THUMB
                                        </small>
                                        <div class="ap-content-thumbmark">
                                            
                                        </div>
                                    </div>
                                    @endif
                                
                                @endif
                            </td>
                            <td width="30%">
                                @if(property_exists($options, 'with_right_thumbmark') && $options->with_right_thumbmark)
            
                                    @if($constituent->right_thumbmark)
                                    <div class="ap-content-thumbmark-container">
                                        <small>
                                            RIGHT THUMB
                                        </small>
                                        <div class="ap-content-photo">
                                            <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->right_thumbmark}}">
                                        </div>
                                    </div>
                                    @else
                                    <div class="ap-content-without-thumbmark-container">
                                        <small>
                                            RIGHT THUMB
                                        </small>
                                        <div class="ap-content-thumbmark">
                                            
                                        </div>
                                    </div>
                                    @endif
                                
                                @endif
                            </td>
                            <td width="30%">
                                @if(property_exists($options, 'with_qr_code') && $options->with_qr_code)
                                    <div class="ap-seal" style="text-align: center !important;">
                                        <small>
                                            SCAN TO VERIFY
                                        </small>
                                    </div>

                                    <div class="ap-mtop-5">
                                        @php
                                            $url = env('BARANGAY_ONLINE_URL') . '/documents/' . $document->slug->code;
                                            $base64encode = base64_encode(\QrCode::format('png')
                                                                            // ->merge(asset('image/logo/vh-favicon.jpg'), 0.2, true)
                                                                            ->size(120)
                                                                            ->errorCorrection('H')
                                                                            ->generate($url));
                                        @endphp
                                        <img src="data:image/png;base64, {!! $base64encode !!} " width="120" height="120" style="display: block; margin-left: auto; margin-right: auto;">
                                    </div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
                
            </tr>
        </table>
    </div>

    <div class="ap-content-details-signature">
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
                            
                            <p>
                                {{$approvals->left_approval->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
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
                    <div class="ap-mtop-10">
                        <small>
                            {{$approvals->left_approval_substitute->label}}
                        </small>
                        
                        @if(property_exists($options, 'with_left_approval_substitute_signature') && $options->with_left_approval_substitute_signature && $document->left_signature_substitute)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->left_signature_substitute}}">
                            
                            <p>
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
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
                        <small>
                            {{$approvals->right_approval->label}}
                        </small>
    
                        @if(property_exists($options, 'with_right_approval_signature') && $options->with_right_approval_signature && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->right_signature }}">
                            <p>
                                {{$approvals->right_approval->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p>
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
                            <p>
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small>
                                {{$approvals->right_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p>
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
        
        <div class="ap-content-document">
            <table width="100%">
                <tr>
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
                        </table>
                    </td>
                    <td width="2%"></td>
                    <td width="49%">
                        <table class="ap-content-table" width="100%">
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
        
    </div>

    <div class="ap-content-tagline">
        <p>
            "{{$barangay->tagline}}"
        </p>
    </div>

</div>