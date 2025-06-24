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

            <p style="font-weight: bold;">
                Complainant/s/Respondent/s state as follows:
            </p>
            <p style="text-align: justify;">
                1. On <span style="text-decoration: underline; font-weight: bold;">{{(new \Carbon\Carbon($inputs->last_settlement_date))->format('F d, Y')}}</span> the parties in this case signed an amicable settlement/received the arbitration award rendered by the Lupon Chairman.
            </p>
            <p style="text-align: justify;">
                2. The period of ten (10) days from the above-stated has expired without any of the parties filing a sworn statement of repudiation of the settlement before the Lupon Chairman a petition for nullification of the arbitration award in court; and
            </p>
            <p style="text-align: justify;">
                3. The amicable settlement/arbitration award is now final and executory.
            </p>

            <p style="text-align: justify;">
                WHEREFORE, Complainant/s/Responden/s request that the corresponding writ of execution be issued by the Lupon Chairman in this case.
            </p>

            <p>
                Date: <span style="text-decoration: underline; font-weight: bold;">{{now()->format('F d, Y')}}</span>
            </p>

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
    </div>
    

</div>