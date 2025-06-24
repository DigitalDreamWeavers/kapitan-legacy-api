<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}" height="175" width="175">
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
                        <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->city_logo }}" height="175" width="175">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-border">
        @if($barangay->caseSetting->header_border)
            <img src="{{ env('CDN_URL') . '/storage/' . $barangay->caseSetting->header_border }}">
        @else
            <img src="{{ asset('assets/images/default-border.png') }}">
        @endif
    </div>
</div>


