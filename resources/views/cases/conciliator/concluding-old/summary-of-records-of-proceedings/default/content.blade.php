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
                                {{$case->respondentFullName('FN MI LN')}}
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

            <div style="text-align: center;">
                <small style="font-style: italic;">
                    Conciliator:
                </small>
                <div>
                    <p style="font-weight: bold; font-size: 24px; margin: 0px; font-family: ArialRegular;">
                        {{$case->conciliation_notice_to_chosen_pangkat_chairman}} <span style="font-style: italic;">(Pangkat Chairman)</span>
                    </p>
                </div>
                <div style="margin-top: 5px;">
                    <p style="font-weight: bold; font-size: 24px; margin: 0px; font-family: ArialRegular;">
                        {{$case->conciliation_notice_to_chosen_pangkat_secretary}} <span style="font-style: italic;">(Pangkat Secretary)</span>
                    </p>
                </div>
                <div style="margin-top: 5px;">
                    <p style="font-weight: bold; font-size: 24px; margin: 0px; font-family: ArialRegular;">
                        {{$case->conciliation_notice_to_chosen_pangkat_member}} <span style="font-style: italic;">(Pangkat Member)</span>
                    </p>
                </div>
            </div>

            <table width="100%" style="margin-top: 20px;">
                <tr>
                    <td width="50%">
                        <div style="text-align: center;">
                            <small style="font-style: italic;">
                                Date and Time:
                            </small>
                            <p style="margin: 0px; font-weight: bold;">
                                {{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}} {{(new \Carbon\Carbon($inputs->scheduled_time))->format('H:iA')}}
                            </p>
                        </div>
                    </td>
                    <td width="50%">
                        <div style="text-align: center;">
                            <small style="font-style: italic;">
                                No. of Proceedings:
                            </small>
                            <p style="margin: 0px; font-weight: bold;">
                                {{$inputs->no_of_proceedings}}
                            </p>
                        </div>
                        
                    </td>
                </tr>
            </table>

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
        </div>

    </div>

    <div class="ap-content-signature">
        <p class="ap-notified" style="font-style: italic;">
            Attendance Record:
        </p>
        <table width="100%">
            <tr>
                <td width="100%">
                    <p class="ap-notified" style="margin: 0px;">
                        A. Conciliator
                    </p>
                </td>
            </tr>
            <tr>
                <td width="100%">
                    <table width="100%">
                        <tr>
                            <td width="5%"></td>
                            <td width="30%" style="vertical-align: top;">
                                <div style="text-align: center;">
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
                            <td width="30%" style="vertical-align: top;">
                                <div style="text-align: center;">
                                    <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                                        @if($case->conciliation_notice_to_chosen_pangkat_secretary)
                                            {{$case->conciliation_notice_to_chosen_pangkat_secretary}}
                                        @else
                                            NOT INDICATED
                                        @endif
                                    </p>
                                    <small class="ap-label">
                                        PANGKAT SECRETARY
                                    </small>
                                </div>
                            </td>
                            <td width="30%" style="vertical-align: top;">
                                <div style="text-align: center;">
                                    <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                                        @if($case->conciliation_notice_to_chosen_pangkat_member)
                                            {{$case->conciliation_notice_to_chosen_pangkat_member}}
                                        @else
                                            NOT INDICATED
                                        @endif
                                    </p>
                                    <small class="ap-label">
                                        PANGKAT MEMBER
                                    </small>
                                </div>
                            </td>
                            <td width="5%"></td>
                        </tr>
                    </table>
                </td>
            </tr>
            
        </table>
        <table width="100%">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    <p class="ap-notified" style="margin-top: 30px;">
                        B. Complainant/s
                    </p>
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center; margin-top: 30px;">
                        <p class="ap-text" style="margin: 0px; text-decoration: underline;">
                            @if($case->complainant_type == 1)
                                {{$case->complainantFullName('FN MI LN')}}
                            @else
                                {{$case->complainant_group_name}}
                            @endif
                        </p>
                    </div>
                </td>
            </tr>
            <tr>
                <td width="50%" style="vertical-align: top;">
                    <p class="ap-notified" style="margin-top: 10px;">
                        C. Respondent/s
                    </p>
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center; margin-top: 10px;">
                        <p class="ap-text" style="margin: 0px; text-decoration: underline;">
                            @if($case->respondent_type == 1)
                                {{$case->respondentFullName('FN MI LN')}}
                            @else
                                {{$case->respondent_group_name}}
                            @endif
                        </p>
                    </div>
                </td>
            </tr>
        </table>

        <p class="ap-notified" style="font-style: italic;">
            Remarks/Action:
        </p>

        <div style="margin-top: 50px; border-top: 1px solid #999999; width: 1130px;"></div>
        <div style="margin-top: 30px; border-top: 1px solid #999999; width: 1130px;"></div>
    </div>
    

</div>