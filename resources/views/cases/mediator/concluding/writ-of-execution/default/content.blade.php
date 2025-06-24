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
                WHEREAS, on <span style="font-weight: bold;">{{(new \Carbon\Carbon($inputs->amicable_settlement_date))->format('F d, Y')}}</span>, an amicable settlement was signed by the parties in the above-entitled case (or an arbitration award was rendered by the Punong Barangay). WHEREAS, the terms and conditions of the settlement the dispositive portion of the award, read;
            </p>

            <div style="font-family: ArialRegular; font-size: 22px; white-space: pre; word-wrap: break-word; margin-left: 30px; margin-top: -10px; margin-bottom: -10px;">
                {{$inputs->terms_and_conditions}}
            </div>

            <p style="text-align: justify; text-indent: 50px;">
                The said settlement/award is now final and executory;
            </p>

            <p style="text-align: justify; text-indent: 50px;">
                WHEREAS, the party obliged <span style="font-weight: bold;">
                    @if($case->respondent_type == 1)
                        {{$case->respondentFullName('FN MI LN')}}
                    @else
                        {{$case->respondent_group_name}}
                    @endif
                </span> has not complied voluntarily with the aforestated amicable settlement/arbitration award, within the period of fifteen (15) days from the date of hearing on the Motion For Execution;
            </p>

            <p style="text-align: justify; text-indent: 50px;">
                NOW, THEREFORE, in behalf of the Lupong Tagapamayapa and by virtue of the power vested upon me and the Lupon by the Katarungang Pambarangay Law and Rules, I shall cause to be realized from the goods and personal property <span style="font-weight: bold;">
                    @if($case->respondent_type == 1)
                        {{$case->respondentFullName('FN MI LN')}}
                    @else
                        {{$case->respondent_group_name}}
                    @endif
                </span> agreed upon in the said Amicable Settlement (or adjudged in the said arbitration award), unless voluntary compliance of said settlement or award shall have been made upon receipt of.
            </p>
            
            <p>
                Signed this: {{now()->format('F d, Y')}}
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
                            
                            @if($approval->right->position)
                                {{strtoupper($approval->right->position)}}
                            @else
                                NOT INDICATED
                            @endif
                        </small>
                    </div>
                </td>
            </tr>
        </table>

        <p class="ap-notified">
            Copy furnished:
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