<div class="ap-content">

    <div class="ap-content-watermark">
        @if ($barangay->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
        @endif
    </div>

    <div class="ap-content-heading">
        <table width="100%">
            <tr>
                <td width="60%" style="vertical-align: top;">
                    <div style="margin-top: 10px;">
                        <p class="ap-against-name">
                            @if($case->complainant_type == 1)
                                {{$case->complainantFullName()}}
                            @else
                                {{$case->complainant_group_name}}
                            @endif
                        </p>
                        <p class="ap-against-address">
                            {{$case->complainant_address}}
                        </p>
                        <small class="ap-against-label">
                            Complainant/s
                        </small>
                    </div>
                    
                    <div style="margin-top: 40px; margin-bottom: 40px;">
                        <p class="ap-against-text">
                            - Against -
                        </p>
                    </div>

                    <div style="margin-top: 10px;">
                        <p class="ap-against-name">
                            @if($case->respondent_type == 1)
                                {{$case->respondentFullName()}}
                            @else
                                {{$case->respondent_group_name}}
                            @endif
                        </p>
                        <p class="ap-against-address">
                            {{$case->respondent_address}}
                        </p>
                        <small class="ap-against-label">
                            Respondent/s
                        </small>
                    </div>
                    
                </td>
                <td width="40%" style="vertical-align: top;">
                    <table width="100%">
                        <tr>
                            <td width="20%">
                                <small class="ap-case-label">
                                    Case No.
                                </small>
                            </td>
                            <td width="80%">
                                <p class="ap-case-text">
                                    {{$case->case_no}}
                                </p>
                            </td>
                        </tr>
                        <tr>
                            <td width="20%">
                                <small class="ap-case-label">
                                    Case For
                                </small>
                            </td>
                            <td width="80%">
                                <p class="ap-case-text">
                                    {{$case->case_type}}
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-content-case">
        @if(property_exists($content, 'title') && $content->title)
            <h2 class="ap-title">
                {{strtoupper($content->title)}}
            </h2>
        @endif
        
        @if(property_exists($content, 'subtitle') && $content->subtitle)
            <p class="ap-subtitle">
                {{$content->subtitle}}
            </p>
        @endif

        <div class="ap-body">

            <p style="text-align: justify; text-indent: 50px;">
                We the complainant/s and respondent/s in the above-captioned case, do hereby agree to settle our dispute as follows:
            </p>

            <div style="margin-top: 50px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
            <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>

            <p style="text-align: justify;">and bind ourselves to comply honestly and faithfully with the above terms of settlement.</p>

            <p>
                Entered into this {{now()->format('F d, Y')}}
            </p>
        </div>

    </div>

    <div class="ap-content-signature">

        <table width="100%">
            <tr>
                <td width="50%">
                    <div style="text-align: center;">
                        <p style="font-family: ArialBold; margin: 0px; font-size: 22px;">
                            @if($case->complainant_type == 1)
                                {{$case->complainantFullName('FN MI LN')}}
                            @else
                                {{$case->complainant_group_name}}
                            @endif
                        </p>
                        <small style="font-family: ArialRegular; font-style: italic; font-size: 18px;">
                            Complainant/s
                        </small>
                    </div>
                </td>
                <td width="50%">
                    <div style="text-align: center;">
                        <p style="font-family: ArialBold; margin: 0px; font-size: 22px;">
                            @if($case->respondent_type == 1)
                                {{$case->respondentFullName('FN MI LN')}}
                            @else
                                {{$case->respondent_group_name}}
                            @endif
                        </p>
                        <small style="font-family: ArialRegular; font-style: italic; font-size: 18px;">
                            Respondent/s
                        </small>
                    </div>
                    
                </td>
            </tr>
        </table>

        <p class="ap-notified" style="font-style: italic;">
            Attestation:
        </p>

        <p class="ap-paragraph">
            I hereby certify that the foregoing amicable settlement was entered into by the parties freely and voluntarily after I had explained to them the nature and consequence of such settlement.
        </p>

        <table width="100%">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            @if($case->conciliation_notice_to_chosen_pangkat_chairman)
                            {{strtoupper($case->conciliation_notice_to_chosen_pangkat_chairman)}}
                            @else
                                NOT INDICATED
                            @endif
                        </p>
                        <small class="ap-label">
                            PANGKAT CHAIRMAN
                        </small>
                    </div>
                </td>
                
            </tr>
        </table>
    </div>
    

</div>