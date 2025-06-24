<div class="ap-content">

    <div class="ap-content-watermark">
        @if ($barangay->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
        @endif
    </div>

    @if(property_exists($options, 'show_case_full_header') && $options->show_case_full_header)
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
    @endif

    <div class="ap-content-body">
        @php
            $modifiedContentBody = str_replace(
                '{{content_title}}',
                $content->title,
                $content->body
            );

            $modifiedContentBody = str_replace(
                '{{content_subtitle}}',
                $content->subtitle,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_checked}}',
                '<span class="bx bx-checkbox-checked" style="font-size: 60px; line-height: 38px; vertical-align: middle;"></span>',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_unchecked}}',
                '<span class="bx bx-checkbox" style="font-size: 60px; line-height: 38px; vertical-align: middle;"></span>',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{complainant_name}}',
                $case->complainant_type == 1
                    ? $case->complainantFullName('FN MN LN')
                    : $case->complainant_group_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{complainant_address}}',
                $case->complainant_address,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{complainant_mobile_no}}',
                $case->complainant_mobile_no,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{respondent_name}}',
                $case->respondent_type == 1
                    ? $case->respondentFullName('FN MN LN')
                    : $case->respondent_group_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{respondent_address}}',
                $case->respondent_address,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{respondent_mobile_no}}',
                $case->respondent_mobile_no,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{complainant_signature}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". ($case->complainant_type == 1
                            ? $case->complainantFullName('FN MN LN')
                            : $case->complainant_group_name)
                            ."
                    </p>
                    <p>
                        Complainant/s
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{respondent_signature}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". ($case->respondent_type == 1
                            ? $case->respondentFullName('FN MN LN')
                            : $case->respondent_group_name)
                            ."
                    </p>
                    <p>
                        Respondent/s
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{complainant_respondent_signature_center}}',
                "<table width='100%'>
                    <tr>
                        <td width='50%'>
                            <div style='text-align: center;'>
                                <p style='text-decoration: underline; text-align: center !important;'>
                                    ". ($case->complainant_type == 1
                                        ? $case->complainantFullName('FN MN LN')
                                        : $case->complainant_group_name)
                                        ."
                                </p>
                                <p style='text-align: center !important;'>
                                    Complainant/s
                                </p>
                            </div>
                        </td>
                        <td width='50%'>
                            <div style='text-align: center;'>
                                <p style='text-decoration: underline; text-align: center !important;'>
                                    ". ($case->respondent_type == 1
                                        ? $case->respondentFullName('FN MN LN')
                                        : $case->respondent_group_name)
                                        ."
                                </p>
                                <p style='text-align: center !important;'>
                                    Respondent/s
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{respondent_complainant_signature_center}}',
                "<table width='100%'>
                    <tr>
                        <td width='50%'>
                            <div style='text-align: center;'>
                                <p style='text-decoration: underline; text-align: center !important;'>
                                    ". ($case->respondent_type == 1
                                        ? $case->respondentFullName('FN MN LN')
                                        : $case->respondent_group_name)
                                        ."
                                </p>
                                <p style='text-align: center !important;'>
                                    Respondent/s
                                </p>
                            </div>
                        </td>
                        <td width='50%'>
                            <div style='text-align: center;'>
                                <p style='text-decoration: underline; text-align: center !important;'>
                                    ". ($case->complainant_type == 1
                                        ? $case->complainantFullName('FN MN LN')
                                        : $case->complainant_group_name)
                                        ."
                                </p>
                                <p style='text-align: center !important;'>
                                    Complainant/s
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{punong_barangay_name}}',
                $committees->punong_barangay_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{punong_barangay_with_position}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". $committees->punong_barangay_name ."
                    </p>
                    <p>
                        ". $committees->punong_barangay_position ."
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{lupon_chairman_name}}',
                $committees->lupon_chairman_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{lupon_chairman_with_position}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". $committees->lupon_chairman_name ."
                    </p>
                    <p>
                        ". $committees->lupon_chairman_position ."
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{lupon_secretary_name}}',
                $committees->lupon_secretary_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{lupon_secretary_with_position}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". $committees->lupon_secretary_name ."
                    </p>
                    <p>
                        ". $committees->lupon_secretary_position ."
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_chairman_name}}',
                $committees->pangkat_chairman_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_chairman_with_position}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". $committees->pangkat_chairman_name ."
                    </p>
                    <p>
                        ". $committees->pangkat_chairman_position ."
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_secretary_name}}',
                $committees->pangkat_secretary_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_secretary_with_position}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". $committees->pangkat_secretary_name ."
                    </p>
                    <p>
                        ". $committees->pangkat_secretary_position ."
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_member_name}}',
                $committees->pangkat_member_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_member_with_position}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". $committees->pangkat_member_name ."
                    </p>
                    <p>
                        ". $committees->pangkat_member_position ."
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{warrant_officer_name}}',
                $committees->warrant_officer_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{warrant_officer_with_position}}',
                "<div>
                    <p style='text-decoration: underline;'>
                        ". $committees->warrant_officer_name ."
                    </p>
                    <p>
                        ". $committees->warrant_officer_position ."
                    </p>
                </div>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_chairman_secretary_member_center}}',
                "<table width='100%'>
                    <tr>
                        <td width='33%'>
                            <div style='text-align: center;'>
                                <p style='text-decoration: underline; text-align: center !important;'>
                                    ". $committees->pangkat_chairman_name ."
                                </p>
                                <p style='text-align: center !important;'>
                                    ". $committees->pangkat_chairman_position ."
                                </p>
                            </div>
                        </td>
                        <td width='34%'>
                            <div style='text-align: center;'>
                                <p style='text-decoration: underline; text-align: center !important;'>
                                    ". $committees->pangkat_secretary_name ."
                                </p>
                                <p style='text-align: center !important;'>
                                    ". $committees->pangkat_secretary_position ."
                                </p>
                            </div>
                        </td>
                        <td width='33%'>
                            <div style='text-align: center;'>
                                <p style='text-decoration: underline; text-align: center !important;'>
                                    ". $committees->pangkat_member_name ."
                                </p>
                                <p style='text-align: center !important;'>
                                    ". $committees->pangkat_member_position ."
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>",
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{date_today}}',
                now()->format('F d, Y'),
                $modifiedContentBody
            );

            if(count($inputs)):
                foreach($inputs as $input):

                $inputValue = $input->value;

                if(strpos($input->key, 'date') !== false):
                    $inputValue = $inputValue
                        ? (new \Carbon\Carbon($inputValue))->format('F d, Y')
                        : '';
                elseif(strpos($input->key, 'time') !== false):
                    $inputValue = $inputValue
                        ? (new \Carbon\Carbon($inputValue))->format('h:iA')
                        : '';
                elseif(strpos($input->key, 'statement') !== false):
                    $inputValue = "<div style='padding-left: 50px; padding-right: 50px;'><p style='white-space: pre-wrap;'>".$inputValue."</p></div>";
                endif;

                $modifiedContentBody = str_replace(
                    '{{' . $input->key . '}}',
                    $inputValue,
                    $modifiedContentBody
                );

                endforeach;
                
            endif;

            if(count($tables)):

                foreach($tables as $table):

                    $modifiedContentBody = str_replace(
                        '{{' . $table->key . '}}',
                        formDocumentTable($table),
                        $modifiedContentBody
                    );

                endforeach;

            endif;

        @endphp
        
        {!! $modifiedContentBody !!}
    </div>
</div>