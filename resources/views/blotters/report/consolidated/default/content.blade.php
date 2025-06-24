<div class="ap-content">
    
    <table width="100%" class="ap-table ap-table-divider">
        <thead>
            <tr>
                <th width="7%">BLOTTER NO.</th>
                <th width="7%">TITLE</th>
                <th width="7%">DATE FILED</th>
                <th width="9%">INCIDENT TYPE</th>
                <th width="10%">INCIDENT PLACE</th>
                <th width="10%">INCIDENT DATE AND TIME</th>
                <th width="20%">NARRATIVE</th>
                <th width="20%">RESOLUTION</th>
                <th width="10%">REMARKS</th>
            </tr>
        </thead>

        <tbody>
            @foreach($blotters as $blotter)
            <tr>
                <td>
                    {{$blotter->blotter_no}}
                </td>
                <td>
                    {{$blotter->blotterTitle()}}
                </td>
                <td>
                    {{ (new \Carbon\Carbon($blotter->blotter_date))->format('M, d Y')}}
                </td>
                <td>
                    {{$blotter->incident_type}}
                </td>
                <td>
                    {{$blotter->incident_place}}
                </td>
                <td>
                    {{ (new \Carbon\Carbon($blotter->incident_date))->format('M, d Y') }} {{ (new \Carbon\Carbon($blotter->incident_time))->format('H:iA') }}
                </td>
                <td>
                    {{$blotter->incident_narrative}}
                </td>
                <td>
                    @if($blotter->incident_resolution)
                        {{$blotter->incident_resolution}}
                    @else
                        -
                    @endif
                </td>
                <td>
                    @if($blotter->remarks)
                        {{$blotter->remarks}}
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
                        <small class="ap-label">
                            PREPARED BY:
                        </small>
                        <p class="ap-text" style="margin-bottom: 0px;">
                            ___________________________
                        </p>
                        <small class="ap-position">
                            BARANGAY SECRETARY
                        </small>
                    </div>
                </td>
                <td width="50%" style="vertical-align: top;">
                    <div style="text-align: center;">
                        <small class="ap-label">
                            APPROVED BY:
                        </small>
                        <p class="ap-text" style="margin-bottom: 0px;">
                            ___________________________
                        </p>
                        <small class="ap-position">
                            BARANGAY CHAIRMAN
                        </small>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</div>