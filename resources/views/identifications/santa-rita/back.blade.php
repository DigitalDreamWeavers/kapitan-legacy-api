<div class="ap-content">

    <div class="ap-content-watermark">
        @if ($profile->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $profile->barangay_logo }}">
        @endif
    </div>
    
    @if($identification->constituent_type_id == 1)

    <div class="ap-content-details">
        <div class="ap-other">
            <table width="100%">
                <tr>
                    <td width="33%">
                        <div class="ap-details">
                            <small>
                                TIN NO.
                            </small>
                            <p>
                                {{ $constituent->tin_no ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                    <td width="34%">
                        <div class="ap-details">
                            <small>
                                GSIS/SSS NO.
                            </small>
                            <p>
                                {{ $constituent->gsis_sss_no ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                    <td width="33%">
                        <div class="ap-details">
                            <small>
                                PHILHEALTH NO.
                            </small>
                            <p>
                                {{ $constituent->philhealth_no ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="ap-other">
            <table width="100%">
                <tr>
                    <td width="33%">
                        <div class="ap-details">
                            <small>
                                PAGIBIG NO.
                            </small>
                            <p>
                                {{ $constituent->pagibig_no ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                    <td width="34%">
                        <div class="ap-details">
                            <small>
                                VOTERS ID
                            </small>
                            <p>
                                {{ $constituent->voters_no ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                    <td width="33%">
                        <div class="ap-details">
                            <small>
                                PRECINCT NO.
                            </small>
                            <p>
                                {{ $constituent->precinct_no ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="ap-other">
            <table width="100%">
                <tr>
                    <td width="50%">
                        <div class="ap-details">
                            <small>
                                BLOOD TYPE
                            </small>
                            <p>
                                {{ $constituent->blood_type ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                    <td width="50%">
                        <div class="ap-details">
                            <small>
                                ORGAN DONOR
                            </small>
                            <p>
                                {{ $constituent->organ_donor ?: 'N/a' }}
                            </p>
                        </div>
                    </td>
                    <td width="33%">
                        
                    </td>
                </tr>
            </table>
        </div>
    </div>

    @endif

    <div class="ap-content-approvals">

        <table width="100%">
            <tr>
                <td width="60%">
                    <div class="ap-emergency-details">
                        <small class="ap-label">
                            IN CASE OF EMERGENCY, PLEASE NOTIFY:
                        </small>
            
                        <p class="ap-name">
                            {{ $constituent->emergency_contact_name ?: 'N/a' }}
                            @if($constituent->emergency_contact_no)
                            ({{$constituent->emergency_contact_no}})
                            @endif
                        </p>
            
                        <p class="ap-name">
                            {{ $constituent->emergency_contact_address ?: 'N/a' }}
                        </p>
                    </div>
                </td>
                <td width="40%" style="vertical-align: top;">
                    <div class="ap-emergency-details">
                        <small class="ap-label">
                            VALID UNTIL
                        </small>
                        @php
        
                        if($options->expiration_date->default === 'months'):
                            $expirationDate = now()->addMonths($options->expiration_date->months)->format('F d, Y');
                        elseif($options->expiration_date->default === 'specific'):
                            $expirationDate = (new \Carbon\Carbon($options->expiration_date->specific))->format('F d, Y');
                        else:
                            $expirationDate = now()->addMonths(12)->format('F d, Y');
                        endif;
        
                        @endphp
                        <p class="ap-name">
                            {{strtoupper( $expirationDate )}}
                        </p>
                    </div>
                </td>
            </tr>
        </table>

        @if(property_exists($options, 'with_right_approval') && $options->with_right_approval)
            <div>
                @if(property_exists($options, 'with_right_approval_signature') && $options->with_right_approval_signature)
                <div class="ap-approval-with-signature">
                    <img src="{{ asset('assets/images/santa-rita/sta-rita-signature.png') }}" style="width: 35%;">
                    <p>
                        {{$approvals->right_approval->name}}
                    </p>
                    <small>
                        {{$approvals->right_approval->position}}
                    </small>
                </div>
                @else
                <div class="ap-approval-without-signature">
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
    </div>

    <div class="ap-content-footer">
        <div class="ap-details-last">
            <small style="font-family: ArialItalic">
                &copy; Barangay Comprehensive Management Platform (BCMP)
            </small>
        </div>
    </div>
</div>