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

        <table width="100%">
            <tr>
                <td width="10%" style="vertical-align: top;">
                    <p style="font-size: 24px; margin: 0px; font-family: ArialRegular;">
                        To:
                    </p>
                </td>
                <td width="90%" style="vertical-align: top;">
                    <div>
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
                    <div style="margin-top: 5px;">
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

        <div class="ap-body">
            <p style="text-align: justify; text-indent: 50px;">
                You are hereby required to appear before me on <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}}</span> at <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_time))->format('H:iA')}}</span> for the hearing of the motion for execution, copy of which is attached hereto, filed by <span style="font-weight: bold;">
                    @if($case->complainant_type == 1)
                        {{$case->complainantFullName('FN MI LN')}}
                    @else
                        {{$case->complainant_group_name}}
                    @endif
                </span> (complainant/s).
            </p>
            <p>
                Date: {{now()->format('F d, Y')}}
            </p>
        </div>

    </div>

    <div class="ap-content-signature">

        <div style="margin-top: 50px;">
            <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                @if($approval->right->name)
                {{strtoupper($approval->right->name)}}
                @else
                    NOT INDICATED
                @endif
            </p>
            <small class="ap-label">
                
                @if($approval->right->position)
                    {{strtoupper($approval->right->position)}}
                @else
                    NOT INDICATED
                @endif
            </small>
        </div>

        <p class="ap-notified">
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