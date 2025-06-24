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

            <p style="text-align: justify;">
                This is to certify that:
            </p>

            <p>
                1. There has been a personal confrontation between the parties before the Punong Barangay;
            </p>

            <p>
                2. A settlement was reached;
            </p>

            <p>
                3. The settlement has been repudiated in a statement sworn to before the Punong Barangay by <span style="font-weight: bold;">{{$inputs->sworn_by}}</span> on ground of <span style="font-weight: bold;">{{$inputs->on_ground_of}}</span>; and
            </p>

            <p>
                4. Therefore, the corresponding complaint for the dispute may now be filed in court/government office.
            </p>

            <p>
                Issued this: {{now()->format('F d, Y')}}
            </p>

    </div>

    <div class="ap-content-signature">

        <div style="margin-top: 50px;">
            <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                @if($approval->left->name)
                {{strtoupper($approval->left->name)}}
                @else
                    NOT INDICATED
                @endif
            </p>
            <small class="ap-label">
                LUPON SECRETARY
            </small>
        </div>

        <div style="margin-top: 50px;">
            <p class="ap-notified">
                ATTESTED:
            </p>
            <p class="ap-text" style="margin-bottom: 0px; margin-top: 50px; text-decoration: underline;">
                @if($approval->right->name)
                {{strtoupper($approval->right->name)}}
                @else
                    NOT INDICATED
                @endif
            </p>
            <small class="ap-label">
                LUPON CHAIRMAN
            </small>
        </div>

    </div>
    

</div>