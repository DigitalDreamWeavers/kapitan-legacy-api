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

        <p class="ap-greetings">
            TO: <span style="font-weight: bold; text-decoration: underline;">
                @if($case->respondent_type == 1)
                    {{$case->respondentFullName('FN MI LN')}}
                @else
                    {{$case->respondent_group_name}}
                @endif
            </span>
        </p>

        <div class="ap-body">
            <p style="text-align: justify; text-indent: 50px;">
                You are hereby summoned to appear before me in person together with your witnesses, on the <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}}</span> at <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_time))->format('H:iA')}}</span>, then and there to answer to a complaint made before me, a copy of which is attached hereto, for mediation of your dispute with complainant/s. You are hereby warned that if you refuse or willfully fail to appear in obedience to this summons, you may be barred from filing any counterclaim arising from said complaint.
            </p>
            <p>
                FAIL NOT or else face punishment as for indirect contempt of court.
            </p>
            <p>
                Issued this: {{now()->format('F d, Y')}}
            </p>
        </div>

    </div>

    <div class="ap-content-signature">
        <table width="100%">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            {{strtoupper($approval->right->name)}}
                        </p>
                        <small class="ap-label">
                            PUNONG BARANGAY
                        </small>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-content-officer-return">

        <hr style="border-top: dotted 1px;">

        <h2 class="ap-title">
            OFFICER'S RETURN
        </h2>

        <div class="ap-body">
            <p>
                I served this summons upon respondent/s <span style="font-weight: bold;">
                    @if($case->respondent_type == 1)
                        {{$case->respondentFullName('FN MI LN')}}
                    @else
                        {{$case->respondent_group_name}}
                    @endif
                </span> on the day of {{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}}.
            </p>

            <ul class="ap-list">
                <li>
                    <p style="margin: 0px;">
                        <span class="bx bx-checkbox" style="font-size: 40px; vertical-align: middle;"></span> 1. Handling to him/her said summons in-person, or
                    </p>
                </li>
                <li>
                    <p style="margin: 0px;">
                        <span class="bx bx-checkbox" style="font-size: 40px; vertical-align: middle;"></span> 2. Handling to him/her said summons and refused to receive it or
                    </p>
                </li>
                <li>
                    <p style="margin: 0px;">
                        <span class="bx bx-checkbox" style="font-size: 40px; vertical-align: middle;"></span> 3. Leaving said summons at his/her dwelling with __________________
                    </p>
                </li>
                <li>
                    <p style="margin: 0px;">
                        <span class="bx bx-checkbox" style="font-size: 40px; vertical-align: middle;"></span> 4. Leaving said summons at his/her office/place of business with __________________ a competent person in charge thereof.
                    </p>
                </li>
            </ul>

        </div>
        
    </div>

    <div class="ap-content-signature" style="margin-top: 20px;">
        <table width="100%">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    <small class="ap-label">
                        Received by Respondent/Representative:
                    </small>

                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; margin-top: 50px; text-decoration: underline;">
                            @if($case->respondent_type == 1)
                                {{$case->respondentFullName('FN MI LN')}}
                            @else
                                {{$case->respondent_group_name}}
                            @endif
                        </p>
                        <small class="ap-label">
                            SIGNATURE
                        </small>
                    </div>
                    
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; margin-top: 80px; text-decoration: underline;">
                            @if(property_exists($inputs, 'warrant_officer') && $inputs->warrant_officer)
                                {{strtoupper($inputs->warrant_officer)}}
                            @else
                                NOT INDICATED
                            @endif
                        </p>
                        <small class="ap-label">
                            WARRANT OFFICER
                        </small>
                    </div>
                    <div style="margin-top: 40px; text-align: center;">
                        <div style="margin: auto; width: 200px; border-top: 1px solid black;"></div>
                        <small class="ap-label">
                            DATE
                        </small>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</div>