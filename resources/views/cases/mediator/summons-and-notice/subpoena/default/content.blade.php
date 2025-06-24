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
                    @if(property_exists($inputs, 'subpoenas') && $inputs->subpoenas)

                        @foreach($inputs->subpoenas as $key => $subpoena)

                        @if(!$key)
                        <div>
                            @if(property_exists($subpoena, 'full_name') && $subpoena->full_name)
                                <p style="font-weight: bold; font-size: 24px; margin: 0px; font-family: ArialRegular;">
                                    {{$subpoena->full_name}}
                                </p>
                            @endif
                            @if(property_exists($subpoena, 'occupation') && $subpoena->occupation)
                                <small style="font-size: 16px; font-family: ArialRegular;">
                                    {{$subpoena->occupation}}
                                </small>
                            @endif
                        </div>
                        @else
                        <div style="margin-top: 5px;">
                            @if(property_exists($subpoena, 'full_name') && $subpoena->full_name)
                                <p style="font-weight: bold; font-size: 24px; margin: 0px; font-family: ArialRegular;">
                                    {{$subpoena->full_name}}
                                </p>
                            @endif
                            @if(property_exists($subpoena, 'occupation') && $subpoena->occupation)
                                <small style="font-size: 16px; font-family: ArialRegular;">
                                    {{$subpoena->occupation}}
                                </small>
                            @endif
                        </div>
                        @endif

                        @endforeach

                    @endif
                </td>
            </tr>
        </table>

        <div class="ap-body">
            <p style="text-align: center;">
                WITNESSES
            </p>
            <p style="text-align: justify; text-indent: 50px;">
                You are hereby commanded to appear before me on <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_date))->format('F d, Y')}}</span> at <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->scheduled_time))->format('H:iA')}}</span>, then and there to testify in the hearing of the above-captioned case.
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
                            @if($approval->right->name)
                            {{strtoupper($approval->right->name)}}
                            @else
                                NOT INDICATED
                            @endif
                        </p>
                        <small class="ap-label">
                            PUNONG BARANGAY
                        </small>
                    </div>
                </td>
            </tr>
        </table>
    </div>
    

</div>