<div class="ap-content">

    <table width="100%" class="ap-content-table">
        <tr>
            <td width="30%">
                <div>
                    @php
                        $url = env('BARANGAY_ONLINE_URL') . '/identifications/' . $identification->slug->code;
                        $base64encode = base64_encode(\QrCode::format('png')
                                                        // ->merge(asset('image/logo/vh-favicon.jpg'), 0.2, true)
                                                        ->size(100)
                                                        ->errorCorrection('H')
                                                        ->generate($url));
                    @endphp
                    <img src="data:image/png;base64, {!! $base64encode !!} " width="100" height="100" style="display: block; margin-left: auto; margin-right: auto;">
                </div>

                <div class="ap-content-approvals">

                    @if(property_exists($options, 'with_left_approval') && $options->with_left_approval)
                        <div>
                            @if(property_exists($options, 'with_left_approval_signature') && $options->with_left_approval_signature && $identification->left_signature)
                            <div class="ap-approval-with-signature">
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $identification->left_signature }}">
                                <p>
                                    {{$approvals->left_approval->name}}
                                </p>
                                <small>
                                    {{$approvals->left_approval->position}}
                                </small>
                            </div>
                            @else
                            <div class="ap-approval-without-signature">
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

                    @if(property_exists($options, 'with_right_approval') && $options->with_right_approval)
                        <div style="margin-top: 20px;">
                            @if(property_exists($options, 'with_right_approval_signature') && $options->with_right_approval_signature && $identification->right_signature)
                            <div class="ap-approval-with-signature">
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $identification->right_signature }}">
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
            </td>

            <td width="70%">

                <div class="ap-content-details">

                    <div class="ap-watermark">
                        <img src="{{ asset('assets/images/kabataan-id/sk-logo.png') }}">
                    </div>
                    
                    <h5 class="ap-title">
                        BENEFITS AND PRIVILEGES OF THE KATIPUNAN NG KABATAAN IDENTIFICATION CARD
                    </h5>

                    <p class="ap-text">
                        1. Every KK Identification Card holder is entitled to certain privileges and benefits to partner establishments, stores and local products like discounts, rewards, perks points or even freebies, as prescribed by the policies and memorandum of agreement to be issued and undertaken by the SK or barangay.
                    </p>

                    <p class="ap-text">
                        2. The KK Identification Card shall be considered as a competent proof of identity within the territorial jurisdiction of the Barangay or as a secondary identification card.
                    </p>

                    <p class="ap-text"f>
                        3. This KK Identification Card is valid until the ID holder reaches the age of 30 years old.
                    </p>

                    <p class="ap-text">
                        4. All KK ID holder will also have access and rights to future public facilities of the Sangguniang Kabataan.
                    </p>

                    <p class="ap-text">
                        5. This ID is valid in the said Barangay and can be used in transactions within the City/Municipality.
                    </p>
                </div>

                <div class="ap-content-footer">

                    <div class="ap-details-last">
                        <small style="font-family: ArialItalic">
                            &copy; Barangay Comprehensive Management Platform (BCMP)
                        </small>
                    </div>
            
                    
                </div>
            </td>
        </tr>
    </table>

</div>