<div class="ap-content">

    <div class="ap-content-watermark">
        @if ($barangay->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
        @endif
    </div>

    <table width="100%">
        <tr>
            <td width="10%" style="vertical-align: top;">
                <p style="font-size: 24px; margin: 0px; font-family: ArialRegular;">
                    To:
                </p>
            </td>
            <td width="90%" style="vertical-align: top;">
                <div style="margin-top: 10px;">
                    <p style="font-weight: bold; font-size: 24px; margin: 0px; font-family: ArialRegular;">
                        @if($case->complainant_type == 1)
                            {{$case->complainantFullName('FN MI LN')}}
                        @else
                            {{$case->complainant_group_name}}
                        @endif
                    </p>
                    <small style="font-size: 16px; font-family: ArialRegular;">
                        Complainant/s
                    </small>
                </div>

                <div style="margin-top: 10px;">
                    <p style="font-weight: bold; font-size: 24px; margin: 0px; font-family: ArialRegular;">
                        @if($case->respondent_type == 1)
                            {{$case->respondentFullName('FN MI LN')}}
                        @else
                            {{$case->respondent_group_name}}
                        @endif
                    </p>
                    <small style="font-size: 16px; font-family: ArialRegular;">
                        Respondent/s
                    </small>
                </div>
            </td>
        </tr>
    </table>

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
                You are hereby required to appear before the Pangkat on <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}}</span> at <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_time))->format('H:iA')}}</span> for a hearing of the above-entitle case.
            </p>
            <p>
                Issued this: {{now()->format('F d, Y')}}
            </p>
        </div>

    </div>

    <div class="ap-content-signature">

        <div style="margin-top: 50px;">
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

        <table width="100%" style="margin-top: 50px;">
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

        <p class="ap-notified" style="margin-top: 50px;">
            Notified this: ____________________
        </p>

        <table width="100%" style="margin-top: 50px;">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            @if($case->complainant_type == 1)
                                {{$case->complainantFullName('FN MI LN')}}
                            @else
                                {{$case->complainant_group_name}}
                            @endif
                        </p>
                        <small class="ap-label">
                            Complainant/s
                        </small>
                    </div>
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            @if($case->respondent_type == 1)
                                {{$case->respondentFullName('FN MI LN')}}
                            @else
                                {{$case->respondent_group_name}}
                            @endif
                        </p>
                        <small class="ap-label">
                            Respondent/s
                        </small>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    

</div>