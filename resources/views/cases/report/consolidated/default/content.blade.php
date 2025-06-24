<div class="ap-content">
    
    <table width="100%" class="ap-table ap-table-divider">
        <thead>
            <tr>
                <th width="7%">CASE NO.</th>
                <th width="15%">CASE TITLE</th>
                <th width="7%">COMPLAINT TITLE</th>
                <th width="3%">NATURE</th>
                <th width="7%">FILED DATE</th>
                <th width="5%">DATE OF INITIAL CONFRONTATION</th>
                <th width="3%">ACTION TAKEN</th>
                <th width="7%">DATE OF SETTLEMENT OR AWARD</th>
                <th width="7%">DATE OF EXECUTION OF SETTLEMENT OR AWARD</th>
                <th width="27%">MAIN POINT OF AGREEMENT</th>
                <th width="5%">STATUS OF COMPLIANCE</th>
                <th width="5%">REMARKS</th>
            </tr>
        </thead>

        <tbody>
            @foreach($cases as $case)
            <tr>
                <td>
                    {{$case->caseNo('PREFIX-DATE-NO')}}
                </td>
                <td>
                    {{$case->caseTitle()}}
                </td>
                <td>
                    {{$case->case_type}}
                </td>
                <td>
                    @if($case->nature_of_case)
                        {{$case->nature_of_case}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    {{(new \Carbon\Carbon($case->case_filed_date))->format('M d, Y')}}
                </td>
                <td>
                    @if($case->initial_confrontation_date)
                        {{(new \Carbon\Carbon($case->initial_confrontation_date))->format('M d, Y')}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($case->action_taken)
                        {{$case->action_taken}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($case->settlement_or_award_date)
                        {{(new \Carbon\Carbon($case->settlement_or_award_date))->format('M d, Y')}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($case->execution_of_settlement_or_award_date)
                        {{(new \Carbon\Carbon($case->execution_of_settlement_or_award_date))->format('M d, Y')}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($case->main_point_of_agreement)
                        {{$case->main_point_of_agreement}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($case->status_of_compliance)
                        {{$case->status_of_compliance}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($case->remarks)
                        {{$case->remarks}}
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
            
        </tbody>
    </table>

    <div class="ap-content-signature">
        <table width="100%">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            {{strtoupper($caseSetting->barangay_secretary_name)}}
                        </p>
                        <small class="ap-position">
                            {{strtoupper($caseSetting->barangay_secretary_position)}}
                        </small>
                    </div>
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <p class="ap-text" style="margin-bottom: 0px; text-decoration: underline;">
                            {{strtoupper($caseSetting->punong_barangay_name)}}
                        </p>
                        <small class="ap-position">
                            {{strtoupper($caseSetting->punong_barangay_position)}}
                        </small>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</div>