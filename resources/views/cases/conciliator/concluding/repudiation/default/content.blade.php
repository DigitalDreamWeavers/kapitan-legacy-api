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
                I/WE hereby repudiate the settlement/agreement for arbitration on the ground that my/our consent was vitiated by:
            </p>

            
            <ul class="ap-list"
                style="list-style: none;">
                <li>
                    <p style="margin: 0px;">
                        <span class="bx bx-checkbox" style="font-size: 40px; vertical-align: middle;"></span> Fraud.
                    </p>

                    <div style="padding-left: 50px; padding-right: 50px;">
                        <p style="text-align: justify; white-space: pre-wrap; margin-top: -30px;">
                            {{$inputs->fraud_statement}}
                        </p>
                    </div>
                </li>
                <li>
                    <p style="margin: 0px;">
                        <span class="bx bx-checkbox" style="font-size: 40px; vertical-align: middle;"></span> Violence.
                    </p>

                    <div style="padding-left: 50px; padding-right: 50px;">
                        <p style="text-align: justify; white-space: pre-wrap; margin-top: -30px;">
                            {{$inputs->violence_statement}}
                        </p>
                    </div>
                </li>
                <li>
                    <p style="margin: 0px;">
                        <span class="bx bx-checkbox" style="font-size: 40px; vertical-align: middle;"></span> Intimidation.
                    </p>

                    <div style="padding-left: 50px; padding-right: 50px;">
                        <p style="text-align: justify; white-space: pre-wrap; margin-top: -30px;">
                            {{$inputs->intimidation_statement}}
                        </p>
                    </div>
                </li>
            </ul>
        
            <p>
                Issued this: {{now()->format('F d, Y')}}
            </p>
        </div>
    </div>

    <div class="ap-content-signature">

        <table width="100%" style="margin-top: 50px;">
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

        <p class="ap-notified" style="margin-top: 50px;">
            SUBSCRIBED AND SWORN TO before me this <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}}</span> at <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_time))->format('H:iA')}}</span>.
        </p>

        <table width="100%">
            <tr>
                <td width="50%">
                    <div>
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            @if($case->conciliation_notice_to_chosen_pangkat_chairman)
                                {{$case->conciliation_notice_to_chosen_pangkat_chairman}}
                            @else
                                NOT INDICATED
                            @endif
                        </p>
                        <small class="ap-label">
                            PANGKAT CHAIRMAN
                        </small>
                    </div>
                </td>
                <td width="50%">
                    
                </td>
                
            </tr>
        </table>

        <p class="ap-notified" style="margin-top: 50px;">
            Received and filed this: ___________________
        </p>

    </div>
    

</div>