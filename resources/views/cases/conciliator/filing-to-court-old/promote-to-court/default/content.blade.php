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
                This is to certify that:
            </p>
            <p style="text-align: justify;">
                1. There has been mediation between the parties before the Punong Barangay but Mediation failed;
            </p>
            <p style="text-align: justify;">
                2. The Punong Barangayset a Constitution of Pangkat Tagapagkasundo wast constituted;
            </p>
            <p style="text-align: justify;">
                3. There has been a conciliation proceeding before the Pangkat Tagapagkasundo but conciliation failed and;
            </p>

            <p style="text-align: justify;">
                4. THEREFORE, the corresponding complaint for the dispute may now be filed in the Court of Government Office.
            </p>

            <p>
                Issued this: {{now()->format('F d, Y')}}
            </p>

    </div>

    <div class="ap-content-signature">

        <table width="100%">
            <tr>
                <td width="50%">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            @if($case->pangkat_secretary)
                            {{strtoupper($case->pangkat_secretary)}}
                            @else
                                NOT INDICATED
                            @endif
                        </p>
                        <small class="ap-label">
                            PANGKAT SECRETARY
                        </small>
                    </div>
                </td>
                <td width="50%">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            @if($case->pangkat_chairman)
                            {{strtoupper($case->pangkat_chairman)}}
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