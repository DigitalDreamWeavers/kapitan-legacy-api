<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="125" width="125">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">Republic of the Philippines</p>
                    <p class="ap-header-city">{{ucwords(strtolower($barangay->city_name))}}</p>
                    <p class="ap-header-barangay">Barangay {{ucwords(strtolower($barangay->barangay_name))}}</p>
                    <p class="ap-header-office">OFFICE OF THE LUPONG TAGAPAMAYAPA</p>
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="125" width="125">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <p class="ap-header-title" style="margin-bottom: 0px !important;">CONSOLIDATED REPORTS ON CASES FILES, ACTION TAKEN</p>
    <p class="ap-header-title" style="margin-top: 0px !important; margin-bottom: 0px !important;">AND OTHER INFORMATIONS ON KP IMPLEMENTATION</p>

    <p class="ap-header-subtitle" style="margin-bottom: 0px !important;">
        Covered Date:
        @if($from == $to)
            <span style="font-weight: bold;">{{(new \Carbon\Carbon($from))->format('F d, Y')}}</span>
        @else
            <span style="font-weight: bold;">{{(new \Carbon\Carbon($from))->format('F d, Y')}}</span> ~ <span style="font-weight: bold;">{{(new \Carbon\Carbon($to))->format('F d, Y')}}</span>
        @endif
    </p>
    <p class="ap-header-subtitle" style="margin-top: 0px;">
        Total:
        <span style="font-weight: bold;">
            {{$cases->count()}} {{$cases->count() > 1 ? 'cases':'case'}}
        </span>
    </p>
</div>


